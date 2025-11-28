<?php

namespace App\Controllers;

class UI extends BaseController
{
    public function buttons()
    {
        $data = [
            'title' => 'Buttons',
            'page' => 'ui-buttons'
        ];

        return view('pages/ui/buttons', $data);
    }

    public function alerts()
    {
        $data = [
            'title' => 'Alerts',
            'page' => 'ui-alerts'
        ];

        return view('pages/ui/alerts', $data);
    }

    // Process form
    public function calculate()
    {
        // Step 1: Get number from user input (POST)
        $number = $this->request->getPost('number');

        // Step 2: Define a callback function (squares a number)
        $squareCallback = function ($value) {
            return $value * $value;
        };

        // Step 3: Call the callback function manually
        // 🔥 >>> THIS is where callback is actually called <<<
        $result = $this->callCallback($squareCallback, $number);

        // Pass data to view
        $data = [
            'number'  => $number,
            'squared' => $result
        ];

        return view('pages/ui/square_result', $data);
    }

    // Common function that accepts a callback function
    private function callCallback($callback, $value)
    {
        // Call the callback function and return the result
        return $callback($value);
    }



    public function cards()

    {
        // ==================================================
        // SAMPLE DATA - Array of Students with Details
        // ==================================================
        $students = [
            [
                'id' => 1,
                'name' => 'Raj Kumar',
                'email' => 'raj.kumar@example.com',
                'phone' => '9876543210',
                'marks' => 85,
                'subjects' => ['Math', 'Physics', 'Chemistry']
            ],
            [
                'id' => 2,
                'name' => 'Priya Singh',
                'email' => 'priya.singh@example.com',
                'phone' => '9123456789',
                'marks' => 92,
                'subjects' => ['English', 'History', 'Geography']
            ],
            [
                'id' => 3,
                'name' => 'Amit Patel',
                'email' => 'amit.patel@example.com',
                'phone' => '8765432109',
                'marks' => 78,
                'subjects' => ['Biology', 'Chemistry', 'Botany']
            ],
            [
                'id' => 4,
                'name' => 'Neha Sharma',
                'email' => 'neha.sharma@example.com',
                'phone' => '9999888877',
                'marks' => 88,
                'subjects' => ['Math', 'Computer Science', 'Physics']
            ]
        ];

        // ==================================================
        // ARRAY MANIPULATION FUNCTIONS
        // ==================================================

        // 1. count() - Get total number of students
        $total_students = count($students);

        // 2. array_map() - Extract only names from all students
        $names = array_map(fn($student) => $student['name'], $students);

        // 3. array_column() - Extract all emails into a single array
        $emails = array_column($students, 'email');

        // 4. array_filter() - Get students with marks >= 85
        $top_performers = array_filter($students, fn($student) => $student['marks'] >= 85);

        // 5. usort() - Sort students by marks in descending order
        $students_by_marks = $students;
        usort($students_by_marks, fn($a, $b) => $b['marks'] - $a['marks']);

        // 6. array_sum() - Calculate total marks of all students
        $total_marks = array_sum(array_column($students, 'marks'));

        // 7. array_key_exists() - Check if student has 'email' key
        $first_student_has_email = array_key_exists('email', $students[0]);

        // 8. in_array() - Check if 'Math' is in any subject list
        $subjects_flat = array_merge(...array_column($students, 'subjects'));
        $has_math = in_array('Math', $subjects_flat);

        // 9. array_unique() - Get unique subjects from all students
        $unique_subjects = array_unique($subjects_flat);

        // 10. array_slice() - Get first 2 students only
        $top_two_students = array_slice($students, 0, 2);

        // 11. array_combine() - Create mapping of IDs to names
        $ids = array_column($students, 'id');
        $student_names = array_column($students, 'name');
        $id_name_map = array_combine($ids, $student_names);

        // 12. array_reverse() - Reverse the student list
        $reversed_students = array_reverse($students);

        // ==================================================
        // STRING MANIPULATION FUNCTIONS
        // ==================================================

        // 1. strlen() - Get length of first student name
        $name_length = strlen($students[0]['name']);

        // 2. strtoupper() - Convert name to uppercase
        $upper_name = strtoupper($students[0]['name']);

        // 3. strtolower() - Convert name to lowercase
        $lower_name = strtolower($students[0]['name']);

        // 4. ucfirst() - Capitalize first character
        $capitalized = ucfirst('codeigniter');

        // 5. str_replace() - Replace domain in emails
        $modified_emails = array_map(
            fn($email) => str_replace('example.com', 'school.edu', $email),
            $emails
        );

        // 6. strpos() - Find position of '@' in first email
        $at_position = strpos($emails[0], '@');

        // 7. substr() - Extract first 5 characters of name
        $name_prefix = substr($students[0]['name'], 0, 5);

        // 8. explode() - Split phone number by segments
        $phone_parts = explode('1', $students[0]['phone']); // Each digit

        // 9. implode() - Join subject names with comma
        $subjects_string = implode(', ', $students[0]['subjects']);

        // 10. trim() - Remove whitespace (example)
        $trimmed = trim('  CodeIgniter 4  ');

        // 11. str_pad() - Pad name to 20 characters
        $padded_name = str_pad($students[0]['name'], 20, '.', STR_PAD_RIGHT);

        // 12. str_contains() - Check if email contains 'singh'
        $contains_singh = str_contains($emails[1], 'singh');

        // ==================================================
        // COMBINED DATA BINDING TO VIEW
        // ==================================================

        $data = [
            // Original data
            'students' => $students,

            // Array functions results
            'total_students' => $total_students,
            'names' => $names,
            'emails' => $emails,
            'top_performers' => $top_performers,
            'students_by_marks' => $students_by_marks,
            'total_marks' => $total_marks,
            'first_student_has_email' => $first_student_has_email,
            'has_math' => $has_math,
            'unique_subjects' => $unique_subjects,
            'top_two_students' => $top_two_students,
            'id_name_map' => $id_name_map,
            'reversed_students' => $reversed_students,

            // String functions results
            'name_length' => $name_length,
            'upper_name' => $upper_name,
            'lower_name' => $lower_name,
            'capitalized' => $capitalized,
            'modified_emails' => $modified_emails,
            'at_position' => $at_position,
            'name_prefix' => $name_prefix,
            'phone_parts' => $phone_parts,
            'subjects_string' => $subjects_string,
            'trimmed' => $trimmed,
            'padded_name' => $padded_name,
            'contains_singh' => $contains_singh,
        ];

        // Pass data to view
        return view('pages/ui/cards', $data);
    }


    public function typography()
    {
        $data = [
            'title' => 'Typography',
            'page' => 'ui-typography'
        ];

        return view('pages/ui/typography', $data);
    }

    public function iconTabler()
    {
        $data = [
            'title' => 'Tabler Icons',
            'page' => 'icon-tabler'
        ];

        return view('pages/ui/icons_tabler', $data);
    }


    public function forms()
    {
        $data['items'] = [
            "Pen"   => 10,
            "Book"  => 50,
            "Pencil" => 5,
            "Eraser" => 3
        ];

        return view('pages/ui/forms', $data);
    }

    // Handle Form Submit
    public function submitOrder()
    {
        $quantities = $this->request->getPost('qty');

        $total = 0;
        foreach ($quantities as $item => $qty) {
            $price = ($item == "Pen") ? 10 : (($item == "Book") ? 50 : (($item == "Pencil") ? 5 : 3));

            $total += $qty * $price;
        }

        $data = [
            "items" => $quantities,
            "total" => $total
        ];

        return view('pages/ui/order_success', $data);
    }
}
