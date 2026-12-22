<?php

namespace Tests\Feature;

use App\Filament\Resources\CourseResource;
use App\Filament\Resources\CourseResource\Pages\CreateCourse;
use App\Filament\Resources\CourseResource\Pages\EditCourse;
use App\Filament\Resources\CourseResource\Pages\ListCourses;
use App\Filament\Resources\CourseResource\RelationManagers\EnrollmentsRelationManager as CourseEnrollmentsRelationManager;
use App\Filament\Resources\DepartmentResource;
use App\Filament\Resources\DepartmentResource\Pages\CreateDepartment;
use App\Filament\Resources\DepartmentResource\Pages\EditDepartment;
use App\Filament\Resources\DepartmentResource\Pages\ListDepartments;
use App\Filament\Resources\DepartmentResource\RelationManagers\CoursesRelationManager;
use App\Filament\Resources\DepartmentResource\RelationManagers\UsersRelationManager;
use App\Filament\Resources\EnrollmentResource;
use App\Filament\Resources\EnrollmentResource\Pages\CreateEnrollment;
use App\Filament\Resources\EnrollmentResource\Pages\EditEnrollment;
use App\Filament\Resources\EnrollmentResource\Pages\ListEnrollments;
use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\RelationManagers\EnrollmentsRelationManager as UserEnrollmentsRelationManager;
use App\Filament\Resources\UserResource\RelationManagers\TaughtCoursesRelationManager;
use App\Filament\Widgets\CampusStatsOverview;
use App\Filament\Widgets\CampusWelcomeWidget;
use App\Filament\Widgets\EnrollmentsByDepartmentChart;
use App\Filament\Widgets\EnrollmentStatusChart;
use App\Filament\Widgets\LatestEnrollmentsWidget;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class CampusPortalTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->admin()->create([
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    public function test_unauthenticated_visitor_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_only_active_admin_users_can_access_admin_panel(): void
    {
        $activeAdmin = User::factory()->admin()->create(['is_active' => true]);
        $inactiveAdmin = User::factory()->admin()->create(['is_active' => false]);
        $student = User::factory()->student()->create(['is_active' => true]);
        $instructor = User::factory()->instructor()->create(['is_active' => true]);

        $this->actingAs($activeAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Campus Portal')
            ->assertDontSee('FilamentInfoWidget');

        $this->actingAs($inactiveAdmin)->get('/admin')->assertForbidden();
        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($instructor)->get('/admin')->assertForbidden();
    }

    public function test_database_seeder_populates_realistic_campus_dataset(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@campus.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('password', $admin->password));
        $this->assertSame(5, Department::count());
        $this->assertSame(6, User::where('role', 'instructor')->count());
        $this->assertSame(15, User::where('role', 'student')->count());
        $this->assertSame(10, Course::count());
        $this->assertSame(24, Enrollment::count());
    }

    public function test_all_four_resources_expose_at_least_seven_visible_columns_and_seven_distinct_form_inputs(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $instructor = User::factory()->instructor()->create(['department_id' => $department->id]);
        $student = User::factory()->student()->create(['department_id' => $department->id]);
        $course = Course::factory()->create([
            'department_id' => $department->id,
            'instructor_id' => $instructor->id,
        ]);
        Enrollment::factory()->create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall 2026',
        ]);

        foreach ([
            ListUsers::class,
            ListDepartments::class,
            ListCourses::class,
            ListEnrollments::class,
        ] as $listPage) {
            $component = Livewire::test($listPage)->assertSuccessful();
            $visibleColumns = array_filter(
                $component->instance()->getTable()->getColumns(),
                static fn ($column): bool => ! $column->isToggledHiddenByDefault() && ! $column->isHidden(),
            );

            $this->assertGreaterThanOrEqual(
                7,
                count($visibleColumns),
                "{$listPage} must expose at least 7 visible-by-default columns.",
            );
        }

        $inputTypesFound = [];
        foreach ([
            CreateUser::class,
            CreateDepartment::class,
            CreateCourse::class,
            CreateEnrollment::class,
        ] as $createPage) {
            $component = Livewire::test($createPage)->assertSuccessful();
            foreach ($component->instance()->form->getFlatFields(withHidden: true) as $field) {
                $inputTypesFound[$field::class] = true;
            }
        }

        foreach ([
            TextInput::class,
            Select::class,
            DatePicker::class,
            Toggle::class,
            Textarea::class,
            ToggleButtons::class,
            ColorPicker::class,
        ] as $requiredInputType) {
            $this->assertArrayHasKey(
                $requiredInputType,
                $inputTypesFound,
                "Expected form input type {$requiredInputType} to be used across resources.",
            );
        }
    }

    public function test_department_crud_and_unique_code_validation(): void
    {
        $this->actingAsAdmin();

        Livewire::test(CreateDepartment::class)
            ->fillForm([
                'code' => 'PHYS',
                'name' => 'Physics',
                'building' => 'Feynman Hall, Room 101',
                'accent_color' => '#0d9488',
                'established_date' => '1972-09-01',
                'is_active' => true,
                'description' => 'Quantum mechanics and astrophysics.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $department = Department::where('code', 'PHYS')->firstOrFail();

        Livewire::test(CreateDepartment::class)
            ->fillForm([
                'code' => 'PHYS',
                'name' => 'Duplicate Physics',
                'accent_color' => '#0284c7',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['code' => 'unique']);

        Livewire::test(EditDepartment::class, ['record' => $department->getRouteKey()])
            ->fillForm([
                'name' => 'Applied Physics',
                'building' => 'Feynman Hall, Room 202',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Applied Physics', $department->fresh()->name);

        Livewire::test(ListDepartments::class)
            ->assertCanSeeTableRecords([$department])
            ->searchTable('Applied Physics')
            ->assertCanSeeTableRecords([$department]);
    }

    public function test_user_crud_and_optional_password_on_edit(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Jordan Rivera',
                'email' => 'jordan.rivera@campus.test',
                'password' => 'secret1234',
                'student_code' => 'STU-2026-777',
                'role' => 'student',
                'department_id' => $department->id,
                'joined_at' => '2026-08-15',
                'phone' => '555-888-1234',
                'is_active' => true,
                'bio' => 'Computer science undergraduate.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'jordan.rivera@campus.test')->firstOrFail();
        $originalHash = $user->password;

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm([
                'name' => 'Jordan R. Rivera',
                'password' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Jordan R. Rivera', $user->name);
        $this->assertSame($originalHash, $user->password);

        Livewire::test(ListUsers::class)
            ->filterTable('role', 'student')
            ->assertCanSeeTableRecords([$user]);
    }

    public function test_course_and_enrollment_crud_with_composite_unique_validation(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $instructor = User::factory()->instructor()->create(['department_id' => $department->id]);
        $student = User::factory()->student()->create(['department_id' => $department->id]);

        Livewire::test(CreateCourse::class)
            ->fillForm([
                'code' => 'CS-250',
                'title' => 'Systems Programming',
                'department_id' => $department->id,
                'instructor_id' => $instructor->id,
                'level' => 'undergraduate',
                'start_date' => '2026-09-02',
                'credits' => 4,
                'capacity' => 35,
                'is_published' => true,
                'description' => 'Memory management and concurrency.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $course = Course::where('code', 'CS-250')->firstOrFail();

        Livewire::test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->fillForm(['capacity' => 45])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(45, $course->fresh()->capacity);

        Livewire::test(CreateEnrollment::class)
            ->fillForm([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'semester' => 'Fall 2026',
                'enrolled_at' => '2026-08-25',
                'status' => 'enrolled',
                'grade' => 'IP',
                'scholarship_applied' => true,
                'notes' => 'Honors cohort.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('semester', 'Fall 2026')
            ->firstOrFail();

        Livewire::test(CreateEnrollment::class)
            ->fillForm([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'semester' => 'Fall 2026',
                'enrolled_at' => '2026-08-26',
                'status' => 'enrolled',
                'scholarship_applied' => false,
            ])
            ->call('create')
            ->assertHasFormErrors(['course_id' => 'unique']);

        Livewire::test(EditEnrollment::class, ['record' => $enrollment->getRouteKey()])
            ->fillForm([
                'status' => 'completed',
                'grade' => 'A',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('completed', $enrollment->fresh()->status);
        $this->assertSame('A', $enrollment->fresh()->grade);
    }

    public function test_all_five_relation_managers_render_related_records(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $instructor = User::factory()->instructor()->create(['department_id' => $department->id]);
        $student = User::factory()->student()->create(['department_id' => $department->id]);
        $course = Course::factory()->create([
            'department_id' => $department->id,
            'instructor_id' => $instructor->id,
        ]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall 2026',
        ]);

        Livewire::test(CoursesRelationManager::class, [
            'ownerRecord' => $department,
            'pageClass' => EditDepartment::class,
        ])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$course]);

        Livewire::test(UsersRelationManager::class, [
            'ownerRecord' => $department,
            'pageClass' => EditDepartment::class,
        ])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$instructor, $student]);

        Livewire::test(CourseEnrollmentsRelationManager::class, [
            'ownerRecord' => $course,
            'pageClass' => EditCourse::class,
        ])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$enrollment]);

        Livewire::test(UserEnrollmentsRelationManager::class, [
            'ownerRecord' => $student,
            'pageClass' => EditUser::class,
        ])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$enrollment]);

        Livewire::test(TaughtCoursesRelationManager::class, [
            'ownerRecord' => $instructor,
            'pageClass' => EditUser::class,
        ])
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$course]);
    }

    public function test_dashboard_widgets_render_metrics_chart_filters_and_latest_enrollments(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@campus.test')->firstOrFail();
        $this->actingAs($admin);

        Livewire::test(CampusStatsOverview::class)
            ->assertSuccessful()
            ->assertSee('Active Students')
            ->assertSee('Published Courses')
            ->assertSee('Departments')
            ->assertSee('Active Enrollments')
            ->assertSee('fi-wi-stats-overview-stat-chart');

        $chart = Livewire::test(EnrollmentsByDepartmentChart::class)
            ->assertSuccessful()
            ->assertSee('Enrollments by Department')
            ->set('filter', 'Fall 2026')
            ->assertSuccessful()
            ->set('filter', 'Spring 2027')
            ->assertSuccessful();

        $this->assertNotEmpty($chart->instance()->getChartAssistiveContent());

        Livewire::test(LatestEnrollmentsWidget::class)
            ->assertSuccessful()
            ->assertSee('Recent Enrollments')
            ->assertCountTableRecords(5);
    }

    public function test_empty_database_dashboard_and_widgets_render_cleanly(): void
    {
        $this->actingAsAdmin();

        $this->get('/admin')->assertOk()->assertSee('Campus Portal');

        Livewire::test(CampusStatsOverview::class)
            ->assertSuccessful()
            ->assertSee('Across 0 active departments')
            ->assertDontSee('fi-wi-stats-overview-stat-chart');

        $chart = Livewire::test(EnrollmentsByDepartmentChart::class)
            ->assertSuccessful();

        $this->assertSame('No enrollments recorded.', $chart->instance()->getChartAssistiveContent());

        Livewire::test(LatestEnrollmentsWidget::class)
            ->assertSuccessful()
            ->assertCountTableRecords(0)
            ->assertSee('No enrollments recorded');
    }

    public function test_relation_manager_modal_creation_and_duplicate_enrollment_guard(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $instructor = User::factory()->instructor()->create(['department_id' => $department->id]);
        $student = User::factory()->student()->create(['department_id' => $department->id]);

        Livewire::test(CoursesRelationManager::class, [
            'ownerRecord' => $department,
            'pageClass' => EditDepartment::class,
        ])
            ->callTableAction(CreateAction::class, data: [
                'code' => 'CS-499',
                'title' => 'Senior Capstone',
                'instructor_id' => $instructor->id,
                'level' => 'undergraduate',
                'start_date' => '2026-09-02',
                'credits' => 4,
                'capacity' => 25,
                'is_published' => true,
            ])
            ->assertHasNoTableActionErrors();

        $course = Course::where('code', 'CS-499')->firstOrFail();

        Livewire::test(CourseEnrollmentsRelationManager::class, [
            'ownerRecord' => $course,
            'pageClass' => EditCourse::class,
        ])
            ->callTableAction(CreateAction::class, data: [
                'user_id' => $student->id,
                'semester' => 'Fall 2026',
                'enrolled_at' => '2026-08-25',
                'status' => 'enrolled',
                'scholarship_applied' => false,
            ])
            ->assertHasNoTableActionErrors()
            ->callTableAction(CreateAction::class, data: [
                'user_id' => $student->id,
                'semester' => 'Fall 2026',
                'enrolled_at' => '2026-08-26',
                'status' => 'enrolled',
                'scholarship_applied' => false,
            ])
            ->assertHasTableActionErrors(['user_id' => 'unique']);
    }

    public function test_global_search_returns_results_across_all_four_resources(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@campus.test')->firstOrFail();
        $this->actingAs($admin);

        $this->assertNotEmpty(UserResource::getGlobalSearchResults('Avery'));
        $this->assertNotEmpty(DepartmentResource::getGlobalSearchResults('Computer'));
        $this->assertNotEmpty(CourseResource::getGlobalSearchResults('CS-101'));
        $this->assertNotEmpty(EnrollmentResource::getGlobalSearchResults('Fall 2026'));
    }

    public function test_custom_login_page_renders_split_showcase_demo_hint_and_empty_db_fallback(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('campus-login-body')
            ->assertSee('Registrar Sign In')
            ->assertSee('Academic records, courses, and rosters in one quiet ledger.')
            ->assertSee('Ready for initial term setup')
            ->assertSee('Registrar Demo Access')
            ->assertSee('admin@campus.test');

        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Active Departments')
            ->assertSee('Published Courses')
            ->assertSee('Active Students')
            ->assertDontSee('Ready for initial term setup');

        $admin = User::where('email', 'admin@campus.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Campus Portal')
            ->assertSee('REGISTRAR OFFICE')
            ->assertSee('Academic Year 2026–2027')
            ->assertSee('Active Term: Fall 2026');
    }

    public function test_campus_welcome_widget_renders_greeting_term_and_quick_actions(): void
    {
        $admin = $this->actingAsAdmin();

        Livewire::test(CampusWelcomeWidget::class)
            ->assertSuccessful()
            ->assertSee($admin->name)
            ->assertSee('Fall 2026 · Academic Year 2026–2027')
            ->assertSee('New Enrollment')
            ->assertSee('Create Course')
            ->assertSee('Add User')
            ->assertSee(EnrollmentResource::getUrl('create'))
            ->assertSee(CourseResource::getUrl('create'))
            ->assertSee(UserResource::getUrl('create'));
    }

    public function test_enrollment_status_chart_handles_seeded_filtered_and_empty_states(): void
    {
        $this->actingAsAdmin();

        $emptyChart = Livewire::test(EnrollmentStatusChart::class)
            ->assertSuccessful()
            ->assertSee('Enrollment Standing')
            ->assertSee('No enrollment statuses yet');

        $this->assertTrue($emptyChart->instance()->isEmpty());
        $this->assertSame('No enrollments recorded.', $emptyChart->instance()->getChartAssistiveContent());

        $this->seed(DatabaseSeeder::class);

        $seededChart = Livewire::test(EnrollmentStatusChart::class)
            ->assertSuccessful()
            ->assertSee('Enrollment Standing')
            ->assertDontSee('No enrollment statuses yet');

        $this->assertFalse($seededChart->instance()->isEmpty());
        $this->assertStringContainsString('Enrolled:', (string) $seededChart->instance()->getChartAssistiveContent());

        $seededChart->set('filter', 'Fall 2026')->assertSuccessful();
        $this->assertFalse($seededChart->instance()->isEmpty());

        $seededChart->set('filter', 'Summer 2027')
            ->assertSuccessful()
            ->assertSee('No enrollment statuses yet');
        $this->assertTrue($seededChart->instance()->isEmpty());
    }
}
