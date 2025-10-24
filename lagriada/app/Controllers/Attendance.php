<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\AttendanceModel;

class Attendance extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();
        $data['students'] = $studentModel->findAll();

        return view('attendance/index', $data);
    }

    public function mark()
    {
        $data = $this->request->getPost();

        if (!isset($data['status']) || !is_array($data['status']) || count($data['status']) === 0) {
            return redirect()->back()->with('error', 'Please mark attendance for at least one student.');
        }

        $attendanceModel = new AttendanceModel();
        $studentModel = new StudentModel();

        foreach ($data['status'] as $student_id => $status) {
            $student = $studentModel->find($student_id);
            if ($student) {
                $attendanceModel->insert([
                    'student_id' => $student['student_id'],
                    'name'       => $student['name'],
                    'class'      => $student['class'],
                    'status'     => $status,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return redirect()->to('/attendance')->with('success', 'Attendance marked successfully!');
    }

    public function history()
    {
        $attendanceModel = new \App\Models\AttendanceModel();

    $date = $this->request->getGet('date') ?? date('Y-m-d');

    $data['date'] = $date;
    $data['records'] = $attendanceModel
        ->where('created_at >=', $date . ' 00:00:00')
        ->where('created_at <=', $date . ' 23:59:59')
        ->orderBy('student_id', 'ASC')
        ->findAll();

    return view('attendance/history', $data);
    }
}
