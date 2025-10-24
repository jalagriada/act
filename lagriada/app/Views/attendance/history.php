<!DOCTYPE html>
<html>
<head>
    <title>Attendance History - All Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4">
    <div class="container">
        <h2>Attendance History (All Students)</h2>

        <form method="get" action="<?= site_url('attendance/history') ?>" class="mb-4">
            <label for="date">Select Date:</label>
            <input type="date" id="date" name="date" value="<?= esc($date) ?>" class="form-control" style="max-width: 250px;" required>
            <button type="submit" class="btn btn-primary mt-2">Filter</button>
        </form>

        <?php if(empty($records)): ?>
            <div class="alert alert-warning">No attendance records found for <?= esc($date) ?>.</div>
        <?php else: ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Time Marked</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($records as $record): ?>
                        <tr>
                            <td><?= esc($record['student_id']) ?></td>
                            <td><?= esc($record['name']) ?></td>
                            <td><?= esc($record['class']) ?></td>
                            <td>
                                <?php
                                    $status = esc($record['status']);
                                    if ($status === 'Present') {
                                        echo '<span class="badge bg-success">Present</span>';
                                    } elseif ($status === 'Absent') {
                                        echo '<span class="badge bg-danger">Absent</span>';
                                    } elseif ($status === 'Late') {
                                        echo '<span class="badge bg-warning text-dark">Late</span>';
                                    } else {
                                        echo esc($status);
                                    }
                                ?>
                            </td>
                            <td><?= esc($record['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="<?= site_url('attendance') ?>" class="btn btn-secondary mt-3">Back to Attendance</a>
    </div>
</body>
</html>
