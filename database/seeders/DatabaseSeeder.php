<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $departmentData = [
            [
                'code' => 'CS',
                'name' => 'Computer Science',
                'building' => 'Turing Hall, Room 200',
                'accent_color' => '#0d9488',
                'established_date' => '1988-09-01',
                'is_active' => true,
                'description' => 'Algorithms, software systems, artificial intelligence, and distributed computing.',
            ],
            [
                'code' => 'MATH',
                'name' => 'Mathematics',
                'building' => 'Euler Pavilion, Room 115',
                'accent_color' => '#0284c7',
                'established_date' => '1965-09-01',
                'is_active' => true,
                'description' => 'Pure and applied mathematics, probability, and quantitative modeling.',
            ],
            [
                'code' => 'BUS',
                'name' => 'Business Administration',
                'building' => 'Keynes Center, Room 310',
                'accent_color' => '#d97706',
                'established_date' => '1974-09-01',
                'is_active' => true,
                'description' => 'Organizational strategy, financial analytics, and ethical leadership.',
            ],
            [
                'code' => 'BIO',
                'name' => 'Biological Sciences',
                'building' => 'Franklin Labs, Room 104',
                'accent_color' => '#059669',
                'established_date' => '1970-09-01',
                'is_active' => true,
                'description' => 'Molecular biology, ecology, genomics, and biomedical research.',
            ],
            [
                'code' => 'HUM',
                'name' => 'Humanities & Design',
                'building' => 'Arendt House, Room 220',
                'accent_color' => '#e11d48',
                'established_date' => '1962-09-01',
                'is_active' => true,
                'description' => 'History, ethics, communication design, and critical media studies.',
            ],
        ];

        $departments = [];
        foreach ($departmentData as $data) {
            $departments[$data['code']] = Department::create($data);
        }

        User::create([
            'department_id' => $departments['CS']->id,
            'name' => 'Jhuvanie Cagampang',
            'email' => 'admin@campus.test',
            'email_verified_at' => now(),
            'password' => $password,
            'role' => 'admin',
            'student_code' => 'ADM-2026-001',
            'phone' => '555-200-0100',
            'joined_at' => '2021-08-15',
            'is_active' => true,
            'bio' => 'University Registrar overseeing academic records, course catalogs, and semester rosters.',
        ]);

        $instructorData = [
            ['name' => 'Prof. Marcus Chen', 'email' => 'm.chen@campus.test', 'dept' => 'CS', 'code' => 'FAC-2026-001', 'phone' => '555-201-0101', 'joined' => '2019-08-20', 'bio' => 'Systems architecture and databases researcher.'],
            ['name' => 'Dr. Priya Nair', 'email' => 'p.nair@campus.test', 'dept' => 'CS', 'code' => 'FAC-2026-002', 'phone' => '555-201-0102', 'joined' => '2020-01-12', 'bio' => 'Machine learning and applied cryptography lead.'],
            ['name' => 'Prof. Henrik Lindqvist', 'email' => 'h.lindqvist@campus.test', 'dept' => 'MATH', 'code' => 'FAC-2026-003', 'phone' => '555-201-0103', 'joined' => '2017-09-01', 'bio' => 'Linear algebra and numerical analysis faculty.'],
            ['name' => 'Dr. Camille Laurent', 'email' => 'c.laurent@campus.test', 'dept' => 'BUS', 'code' => 'FAC-2026-004', 'phone' => '555-201-0104', 'joined' => '2022-08-18', 'bio' => 'Corporate finance and operations management.'],
            ['name' => 'Dr. Samuel Okafor', 'email' => 's.okafor@campus.test', 'dept' => 'BIO', 'code' => 'FAC-2026-005', 'phone' => '555-201-0105', 'joined' => '2018-08-25', 'bio' => 'Cellular genetics and microbiology director.'],
            ['name' => 'Prof. Clara Morales', 'email' => 'c.morales@campus.test', 'dept' => 'HUM', 'code' => 'FAC-2026-006', 'phone' => '555-201-0106', 'joined' => '2021-01-10', 'bio' => 'Visual communication and design history.'],
        ];

        $instructors = [];
        foreach ($instructorData as $data) {
            $instructors[$data['code']] = User::create([
                'department_id' => $departments[$data['dept']]->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'instructor',
                'student_code' => $data['code'],
                'phone' => $data['phone'],
                'joined_at' => $data['joined'],
                'is_active' => true,
                'bio' => $data['bio'],
            ]);
        }

        $studentData = [
            ['name' => 'Avery Brooks', 'email' => 'avery.brooks@campus.test', 'dept' => 'CS', 'code' => 'STU-2026-001', 'active' => true],
            ['name' => 'Jordan Patel', 'email' => 'jordan.patel@campus.test', 'dept' => 'CS', 'code' => 'STU-2026-002', 'active' => true],
            ['name' => 'Maya Lin', 'email' => 'maya.lin@campus.test', 'dept' => 'CS', 'code' => 'STU-2026-003', 'active' => true],
            ['name' => 'Lucas Silva', 'email' => 'lucas.silva@campus.test', 'dept' => 'CS', 'code' => 'STU-2026-004', 'active' => true],
            ['name' => 'Sofia Kim', 'email' => 'sofia.kim@campus.test', 'dept' => 'MATH', 'code' => 'STU-2026-005', 'active' => true],
            ['name' => 'Ethan Gallagher', 'email' => 'ethan.gallagher@campus.test', 'dept' => 'MATH', 'code' => 'STU-2026-006', 'active' => true],
            ['name' => 'Nadia Hassan', 'email' => 'nadia.hassan@campus.test', 'dept' => 'MATH', 'code' => 'STU-2026-007', 'active' => true],
            ['name' => 'Owen Reyes', 'email' => 'owen.reyes@campus.test', 'dept' => 'BUS', 'code' => 'STU-2026-008', 'active' => true],
            ['name' => 'Hannah Cho', 'email' => 'hannah.cho@campus.test', 'dept' => 'BUS', 'code' => 'STU-2026-009', 'active' => true],
            ['name' => 'Mateo Vargas', 'email' => 'mateo.vargas@campus.test', 'dept' => 'BUS', 'code' => 'STU-2026-010', 'active' => true],
            ['name' => 'Zoe Bennett', 'email' => 'zoe.bennett@campus.test', 'dept' => 'BIO', 'code' => 'STU-2026-011', 'active' => true],
            ['name' => 'Caleb Mensah', 'email' => 'caleb.mensah@campus.test', 'dept' => 'BIO', 'code' => 'STU-2026-012', 'active' => true],
            ['name' => 'Amara Osei', 'email' => 'amara.osei@campus.test', 'dept' => 'BIO', 'code' => 'STU-2026-013', 'active' => true],
            ['name' => 'Liam Novak', 'email' => 'liam.novak@campus.test', 'dept' => 'HUM', 'code' => 'STU-2026-014', 'active' => true],
            ['name' => 'Chloe Dubois', 'email' => 'chloe.dubois@campus.test', 'dept' => 'HUM', 'code' => 'STU-2026-015', 'active' => false],
        ];

        $students = [];
        foreach ($studentData as $index => $data) {
            $students[$data['code']] = User::create([
                'department_id' => $departments[$data['dept']]->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'student',
                'student_code' => $data['code'],
                'phone' => sprintf('555-301-%04d', 1001 + $index),
                'joined_at' => sprintf('2025-08-%02d', 10 + $index),
                'is_active' => $data['active'],
                'bio' => 'Full-time student pursuing degree coursework in '.$departments[$data['dept']]->name.'.',
            ]);
        }

        $courseData = [
            ['code' => 'CS-101', 'title' => 'Introduction to Algorithms', 'dept' => 'CS', 'inst' => 'FAC-2026-001', 'credits' => 4, 'capacity' => 40, 'level' => 'undergraduate', 'start' => '2026-09-02', 'published' => true],
            ['code' => 'CS-310', 'title' => 'Database Systems Engineering', 'dept' => 'CS', 'inst' => 'FAC-2026-001', 'credits' => 3, 'capacity' => 30, 'level' => 'undergraduate', 'start' => '2026-09-03', 'published' => true],
            ['code' => 'CS-520', 'title' => 'Applied Machine Learning', 'dept' => 'CS', 'inst' => 'FAC-2026-002', 'credits' => 4, 'capacity' => 25, 'level' => 'graduate', 'start' => '2027-01-19', 'published' => true],
            ['code' => 'MATH-204', 'title' => 'Linear Algebra & Matrices', 'dept' => 'MATH', 'inst' => 'FAC-2026-003', 'credits' => 3, 'capacity' => 35, 'level' => 'undergraduate', 'start' => '2026-09-02', 'published' => true],
            ['code' => 'MATH-415', 'title' => 'Stochastic Modeling', 'dept' => 'MATH', 'inst' => 'FAC-2026-003', 'credits' => 3, 'capacity' => 20, 'level' => 'graduate', 'start' => '2027-01-20', 'published' => true],
            ['code' => 'BUS-210', 'title' => 'Financial Analytics', 'dept' => 'BUS', 'inst' => 'FAC-2026-004', 'credits' => 3, 'capacity' => 35, 'level' => 'undergraduate', 'start' => '2026-09-04', 'published' => true],
            ['code' => 'BUS-350', 'title' => 'Operations & Supply Strategy', 'dept' => 'BUS', 'inst' => 'FAC-2026-004', 'credits' => 3, 'capacity' => 30, 'level' => 'elective', 'start' => '2027-01-21', 'published' => true],
            ['code' => 'BIO-112', 'title' => 'Cellular & Molecular Biology', 'dept' => 'BIO', 'inst' => 'FAC-2026-005', 'credits' => 4, 'capacity' => 28, 'level' => 'undergraduate', 'start' => '2026-09-02', 'published' => true],
            ['code' => 'BIO-405', 'title' => 'Genomics Laboratory Seminar', 'dept' => 'BIO', 'inst' => 'FAC-2026-005', 'credits' => 3, 'capacity' => 18, 'level' => 'graduate', 'start' => '2027-01-22', 'published' => false],
            ['code' => 'HUM-180', 'title' => 'Information & Typography Design', 'dept' => 'HUM', 'inst' => 'FAC-2026-006', 'credits' => 3, 'capacity' => 24, 'level' => 'elective', 'start' => '2026-09-05', 'published' => true],
        ];

        $courses = [];
        foreach ($courseData as $data) {
            $courses[$data['code']] = Course::create([
                'department_id' => $departments[$data['dept']]->id,
                'instructor_id' => $instructors[$data['inst']]->id,
                'code' => $data['code'],
                'title' => $data['title'],
                'credits' => $data['credits'],
                'capacity' => $data['capacity'],
                'level' => $data['level'],
                'start_date' => $data['start'],
                'is_published' => $data['published'],
                'description' => 'Core curriculum offering for '.$data['title'].' with weekly seminars and assessments.',
            ]);
        }

        $enrollmentData = [
            ['stu' => 'STU-2026-001', 'course' => 'CS-101', 'sem' => 'Fall 2026', 'status' => 'completed', 'grade' => 'A', 'date' => '2026-08-20', 'aid' => true],
            ['stu' => 'STU-2026-001', 'course' => 'CS-310', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'IP', 'date' => '2026-08-22', 'aid' => true],
            ['stu' => 'STU-2026-001', 'course' => 'CS-520', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-10', 'aid' => true],
            ['stu' => 'STU-2026-002', 'course' => 'CS-101', 'sem' => 'Fall 2026', 'status' => 'completed', 'grade' => 'A-', 'date' => '2026-08-21', 'aid' => false],
            ['stu' => 'STU-2026-002', 'course' => 'MATH-204', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'IP', 'date' => '2026-08-24', 'aid' => false],
            ['stu' => 'STU-2026-003', 'course' => 'CS-310', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-08-25', 'aid' => true],
            ['stu' => 'STU-2026-003', 'course' => 'CS-520', 'sem' => 'Spring 2027', 'status' => 'waitlisted', 'grade' => null, 'date' => '2026-12-14', 'aid' => false],
            ['stu' => 'STU-2026-004', 'course' => 'CS-101', 'sem' => 'Fall 2026', 'status' => 'dropped', 'grade' => null, 'date' => '2026-08-26', 'aid' => false],
            ['stu' => 'STU-2026-004', 'course' => 'HUM-180', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'B+', 'date' => '2026-09-01', 'aid' => false],
            ['stu' => 'STU-2026-005', 'course' => 'MATH-204', 'sem' => 'Fall 2026', 'status' => 'completed', 'grade' => 'A', 'date' => '2026-08-19', 'aid' => true],
            ['stu' => 'STU-2026-005', 'course' => 'MATH-415', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-11', 'aid' => true],
            ['stu' => 'STU-2026-006', 'course' => 'MATH-204', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'IP', 'date' => '2026-08-27', 'aid' => false],
            ['stu' => 'STU-2026-006', 'course' => 'CS-101', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-15', 'aid' => false],
            ['stu' => 'STU-2026-007', 'course' => 'MATH-415', 'sem' => 'Spring 2027', 'status' => 'waitlisted', 'grade' => null, 'date' => '2026-12-16', 'aid' => true],
            ['stu' => 'STU-2026-008', 'course' => 'BUS-210', 'sem' => 'Fall 2026', 'status' => 'completed', 'grade' => 'B+', 'date' => '2026-08-23', 'aid' => false],
            ['stu' => 'STU-2026-008', 'course' => 'BUS-350', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-12', 'aid' => false],
            ['stu' => 'STU-2026-009', 'course' => 'BUS-210', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'IP', 'date' => '2026-08-28', 'aid' => true],
            ['stu' => 'STU-2026-010', 'course' => 'BUS-350', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-17', 'aid' => false],
            ['stu' => 'STU-2026-011', 'course' => 'BIO-112', 'sem' => 'Fall 2026', 'status' => 'completed', 'grade' => 'A', 'date' => '2026-08-18', 'aid' => true],
            ['stu' => 'STU-2026-011', 'course' => 'BIO-405', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-18', 'aid' => true],
            ['stu' => 'STU-2026-012', 'course' => 'BIO-112', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'B', 'date' => '2026-08-29', 'aid' => false],
            ['stu' => 'STU-2026-013', 'course' => 'BIO-112', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'IP', 'date' => '2026-08-30', 'aid' => false],
            ['stu' => 'STU-2026-014', 'course' => 'HUM-180', 'sem' => 'Fall 2026', 'status' => 'enrolled', 'grade' => 'A-', 'date' => '2026-09-02', 'aid' => true],
            ['stu' => 'STU-2026-014', 'course' => 'HUM-180', 'sem' => 'Spring 2027', 'status' => 'enrolled', 'grade' => null, 'date' => '2026-12-19', 'aid' => true],
        ];

        foreach ($enrollmentData as $data) {
            Enrollment::create([
                'user_id' => $students[$data['stu']]->id,
                'course_id' => $courses[$data['course']]->id,
                'semester' => $data['sem'],
                'status' => $data['status'],
                'grade' => $data['grade'],
                'enrolled_at' => $data['date'],
                'scholarship_applied' => $data['aid'],
                'notes' => $data['aid'] ? 'Merit aid package verified by Registrar.' : null,
            ]);
        }
    }
}
