<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4">
    <div class="container">
        <h2>Student Attendance Management System</h2>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- Button to Attendance History -->
        <div class="mb-3">
            <a href="<?= site_url('attendance/history') ?>" class="btn btn-info">
                View Attendance History
            </a>
        </div>

        <form method="post" action="<?= site_url('attendance/mark') ?>">
            <?= csrf_field() ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): ?>
                        <tr>
                            <td><?= esc($student['student_id']) ?></td>
                            <td><?= esc($student['name']) ?></td>
                            <td><?= esc($student['class']) ?></td>
                            <td>
                                <select name="status[<?= esc($student['id']) ?>]" class="form-select" required>
                                    <option value="" disabled selected>-- Select Status --</option>
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option> 
                                    <option value="Late">Late</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit" class="btn btn-primary">Save Attendance</button>
        </form>
    </div>
</body>
</html>
