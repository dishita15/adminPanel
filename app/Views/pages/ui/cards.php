<?php
// CodeIgniter 4 View - Data Binding and Manipulation Example
// Location: app/Views/data_manipulation_view.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array And String Functions </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #be91b8ff 0%, #dfd5e0ff 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .content {
            padding: 30px;
        }

        .section {
            margin-bottom: 40px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #ad86a7ff;
        }

        .section h2 {
            color: #c4df93ff;
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .section h3 {
            color: #764ba2;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 1.3em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #667eea;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .stat-box {
            display: inline-block;
            background: white;
            padding: 20px 30px;
            margin: 10px 10px 10px 0;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #667eea;
        }

        .stat-box .label {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }

        .stat-box .value {
            color: #667eea;
            font-size: 1.5em;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            margin: 5px 5px 5px 0;
            font-size: 0.9em;
        }

        .info-box {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #764ba2;
        }

        .result {
            background: #e7f3ff;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #667eea;
            font-family: 'Courier New', monospace;
        }

        .result strong {
            color: #667eea;
        }

        code {
            background: #f1f3f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #e83e8c;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #666;
            border-top: 1px solid #ddd;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 15px 0;
        }

        .col-50 {
            flex: 1;
            min-width: 300px;
        }

        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8em;
            }

            table {
                font-size: 0.9em;
            }

            th,
            td {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Header -->
        <header>
            <h1>ARRAY AND STRING FUNTCTIONS</h1>
        </header>

        <div class="content">

            <!-- ===== SECTION 1: STUDENT DATA OVERVIEW ===== -->
            <div class="section">
                <h2>Student Data Overview</h2>

                <div class="row">
                    <div class="col-50">
                        <div class="stat-box">
                            <div class="label">Total Students</div>
                            <div class="value"><?= $total_students; ?></div>
                        </div>
                    </div>
                    <div class="col-50">
                        <div class="stat-box">
                            <div class="label">Total Marks</div>
                            <div class="value"><?= $total_marks; ?></div>
                        </div>
                    </div>
                </div>

                <h3>All Students Details</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Marks</th>
                            <th>Subjects</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><strong><?= $student['id']; ?></strong></td>
                                <td><?= esc($student['name']); ?></td>
                                <td><?= esc($student['email']); ?></td>
                                <td><?= esc($student['phone']); ?></td>
                                <td>
                                    <strong style="color: <?= ($student['marks'] >= 85) ? '#28a745' : '#ffc107'; ?>">
                                        <?= $student['marks']; ?>
                                    </strong>
                                </td>
                                <td><?= implode(', ', $student['subjects']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ===== SECTION 2: ARRAY MANIPULATION FUNCTIONS ===== -->
            <div class="section">
                <h2> Array Functions</h2>

                <!-- 1. count() -->
                <h3>1. count() - Total Students</h3>
                <div class="result">
                    <strong>Function:</strong> <code>count($students)</code><br>
                    <strong>Result:</strong> Total students = <strong><?= $total_students; ?></strong>
                </div>

                <!-- 2. array_map() -->
                <h3>2. array_map() - Extract All Names</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_map(fn($s) => $s['name'], $students)</code><br>
                    <strong>Result:</strong>
                    <?php foreach ($names as $name): ?>
                        <span class="badge"><?= esc($name); ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- 3. array_column() -->
                <h3>3. array_column() - Extract All Emails</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_column($students, 'email')</code><br>
                    <?php foreach ($emails as $email): ?>
                        <div><?= esc($email); ?></div>
                    <?php endforeach; ?>
                </div>

                <!-- 4. array_filter() -->
                <h3>4. array_filter() - Top Performers (Marks ≥ 85)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Marks</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_performers as $student): ?>
                            <tr>
                                <td><?= esc($student['name']); ?></td>
                                <td><?= $student['marks']; ?></td>
                                <td><span class="badge" style="background: #28a745;">Excellent</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- 5. usort() -->
                <h3>5. usort() - Students Sorted by Marks (Descending)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1;
                        foreach ($students_by_marks as $student): ?>
                            <tr>
                                <td><strong><?= $rank++; ?></strong></td>
                                <td><?= esc($student['name']); ?></td>
                                <td><?= $student['marks']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- 6. array_sum() -->
                <h3>6. array_sum() - Total Marks</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_sum(array_column($students, 'marks'))</code><br>
                    <strong>Result:</strong> Total = <strong><?= $total_marks; ?></strong> marks
                </div>

                <!-- 7. array_key_exists() -->
                <h3>7. array_key_exists() - Check Email Key Exists</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_key_exists('email', $students[0])</code><br>
                    <strong>Result:</strong> Email key exists =
                    <strong><?= ($first_student_has_email) ? '✓ Yes' : '✗ No'; ?></strong>
                </div>

                <!-- 8. in_array() -->
                <h3>8. in_array() - Check if 'Math' Subject Exists</h3>
                <div class="result">
                    <strong>Function:</strong> <code>in_array('Math', $subjects_flat)</code><br>
                    <strong>Result:</strong> 'Math' subject =
                    <strong><?= ($has_math) ? '✓ Found' : '✗ Not Found'; ?></strong>
                </div>

                <!-- 9. array_unique() -->
                <h3>9. array_unique() - Unique Subjects</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_unique($subjects_flat)</code><br>
                    <?php foreach ($unique_subjects as $subject): ?>
                        <span class="badge"><?= esc($subject); ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- 10. array_slice() -->
                <h3>10. array_slice() - Top 2 Students</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_two_students as $student): ?>
                            <tr>
                                <td><?= esc($student['name']); ?></td>
                                <td><?= esc($student['email']); ?></td>
                                <td><?= $student['marks']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- 11. array_combine() -->
                <h3>11. array_combine() - ID to Name Mapping</h3>
                <div class="result">
                    <strong>Function:</strong> <code>array_combine($ids, $names)</code><br>
                    <?php foreach ($id_name_map as $id => $name): ?>
                        <div>ID: <?= $id; ?> → Name: <?= esc($name); ?></div>
                    <?php endforeach; ?>
                </div>

                <!-- 12. array_reverse() -->
                <h3>12. array_reverse() - Reversed Student Order</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $pos = 1;
                        foreach ($reversed_students as $student): ?>
                            <tr>
                                <td><?= $pos++; ?></td>
                                <td><?= esc($student['name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ===== SECTION 3: STRING MANIPULATION FUNCTIONS ===== -->
            <div class="section">
                <h2>String Functions</h2>

                <!-- 1. strlen() -->
                <h3>1. strlen() - Length of First Student Name</h3>
                <div class="result">
                    <strong>Function:</strong> <code>strlen('<?= $students[0]['name']; ?>')</code><br>
                    <strong>Result:</strong> Length = <strong><?= $name_length; ?></strong> characters
                </div>

                <!-- 2. strtoupper() -->
                <h3>2. strtoupper() - Convert to Uppercase</h3>
                <div class="result">
                    <strong>Function:</strong> <code>strtoupper('<?= $students[0]['name']; ?>')</code><br>
                    <strong>Result:</strong> <strong><?= $upper_name; ?></strong>
                </div>

                <!-- 3. strtolower() -->
                <h3>3. strtolower() - Convert to Lowercase</h3>
                <div class="result">
                    <strong>Function:</strong> <code>strtolower('<?= $students[0]['name']; ?>')</code><br>
                    <strong>Result:</strong> <strong><?= $lower_name; ?></strong>
                </div>

                <!-- 4. ucfirst() -->
                <h3>4. ucfirst() - Capitalize First Character</h3>
                <div class="result">
                    <strong>Function:</strong> <code>ucfirst('codeigniter')</code><br>
                    <strong>Result:</strong> <strong><?= $capitalized; ?></strong>
                </div>

                <!-- 5. str_replace() -->
                <h3>5. str_replace() - Replace Domain in Emails</h3>
                <div class="result">
                    <strong>Function:</strong> <code>str_replace('example.com', 'school.edu', $email)</code><br>
                    <strong>Original:</strong> <?= esc($emails[0]); ?><br>
                    <strong>Modified:</strong> <?= esc($modified_emails[0]); ?>
                </div>

                <!-- 6. strpos() -->
                <h3>6. strpos() - Find Position of '@' in Email</h3>
                <div class="result">
                    <strong>Function:</strong> <code>strpos('<?= $emails[0]; ?>', '@')</code><br>
                    <strong>Result:</strong> Position = <strong><?= $at_position; ?></strong>
                </div>

                <!-- 7. substr() -->
                <h3>7. substr() - Extract First 5 Characters</h3>
                <div class="result">
                    <strong>Function:</strong> <code>substr('<?= $students[0]['name']; ?>', 0, 5)</code><br>
                    <strong>Result:</strong> <strong><?= $name_prefix; ?></strong>
                </div>

                <!-- 8. explode() -->
                <h3>8. explode() - Split Phone Number into Digits</h3>
                <div class="result">
                    <strong>Function:</strong> <code>explode('', '<?= $students[0]['phone']; ?>')</code><br>
                    <strong>Result:</strong>
                    <?php foreach ($phone_parts as $part): ?>
                        <span class="badge"><?= $part; ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- 9. implode() -->
                <h3>9. implode() - Join Subjects with Comma</h3>
                <div class="result">
                    <strong>Function:</strong> <code>implode(', ', $subjects)</code><br>
                    <strong>Result:</strong> <strong><?= $subjects_string; ?></strong>
                </div>

                <!-- 10. trim() -->
                <h3>10. trim() - Remove Whitespace</h3>
                <div class="result">
                    <strong>Function:</strong> <code>trim(' CodeIgniter 4 ')</code><br>
                    <strong>Result:</strong> <strong>'<?= $trimmed; ?>'</strong> (spaces removed)
                </div>

                <!-- 11. str_pad() -->
                <h3>11. str_pad() - Pad String with Character</h3>
                <div class="result">
                    <strong>Function:</strong> <code>str_pad('<?= $students[0]['name']; ?>', 20, '.', STR_PAD_RIGHT)</code><br>
                    <strong>Result:</strong> <strong>'<?= $padded_name; ?>'</strong>
                </div>

                <!-- 12. str_contains() -->
                <h3>12. str_contains() - Check String Contains 'singh'</h3>
                <div class="result">
                    <strong>Function:</strong> <code>str_contains('<?= $emails[1]; ?>', 'singh')</code><br>
                    <strong>Result:</strong> Contains 'singh' =
                    <strong><?= ($contains_singh) ? '✓ Yes' : '✗ No'; ?></strong>
                </div>
            </div>

            <!-- ===== SECTION 4: KEY CONCEPTS ===== -->
            <div class="section">
                <h2> Key Concepts </h2>

                <h3>How Data Binding Works:</h3>
                <div class="info-box">
                    <strong>Step 1: Create Data Array in Controller</strong>
                    <div class="result" style="margin-top: 10px;">
                        $data = [<br>
                        &nbsp;&nbsp;'students' => $students,<br>
                        &nbsp;&nbsp;'total_marks' => $total_marks,<br>
                        ];
                    </div>
                </div>

                <div class="info-box">
                    <strong>Step 2: Pass Data to View</strong>
                    <div class="result" style="margin-top: 10px;">
                        return view('data_manipulation_view', $data);
                    </div>
                </div>

                <div class="info-box">
                    <strong>Step 3: Access Variables in View</strong>
                    <div class="result" style="margin-top: 10px;">
                        &lt;?= $total_marks; ?&gt;<br>
                        &lt;?= esc($student['name']); ?&gt;
                    </div>
                </div>

            </div>

        </div>


    </div>

</body>

</html>