<?php

/**
 * DashboardController – Stats queries, routes to role dashboard view.
 *
 * One controller — three views.
 * Reads role from session and renders the correct dashboard.
 */
class DashboardController
{
    // ─── index ───────────────────────────────────────────────────
    public function index(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        match (Auth::role()) {
            'admin'   => $this->adminDashboard(),
            'doctor'  => $this->doctorDashboard(),
            'patient' => $this->patientDashboard(),
        };
    }

    // ─── Admin Dashboard ─────────────────────────────────────────
    private function adminDashboard(): void
    {
        $userModel        = new UserModel();
        $appointmentModel = new AppointmentModel();

        // Total users by role — one query, looped in PHP
        $userCounts   = $userModel->countByRole();

        // Appointments today
        $todayCount   = $appointmentModel->countToday();

        // This week by status
        $weekByStatus = $appointmentModel->countThisWeekByStatus();

        // Recent 5 appointments
        $recent       = $appointmentModel->getRecentForAdmin(5);

        $pageTitle = 'Admin Dashboard – ' . APP_NAME;
        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    // ─── Doctor Dashboard ────────────────────────────────────────
    private function doctorDashboard(): void
    {
        $doctorModel      = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $doctor = $doctorModel->findByUserId(Auth::id());

        if (!$doctor) {
            setFlash('danger', 'Doctor profile not found. Contact administrator.');
            Auth::logout();
        }

        // Today's appointments — most important thing a doctor wants to see
        $todayAppts    = $appointmentModel->getTodayByDoctor($doctor['id']);

        // Monthly count
        $monthlyCount  = $appointmentModel->countThisMonthByDoctor($doctor['id']);

        // Next 5 upcoming
        $upcoming      = $appointmentModel->getUpcomingByDoctor($doctor['id'], 5);

        $pageTitle = 'My Dashboard – ' . APP_NAME;
        require_once __DIR__ . '/../views/dashboard/doctor.php';
    }

    // ─── Patient Dashboard ───────────────────────────────────────
    private function patientDashboard(): void
    {
        $appointmentModel  = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();

        $patientId = Auth::id();

        // Active appointments (pending + confirmed)
        $activeAppts  = $appointmentModel->getActiveByPatient($patientId);

        // Next upcoming appointment card
        $nextAppt     = $appointmentModel->getNextByPatient($patientId);

        // Total completed — separate count query
        $completedCount = $appointmentModel->countFiltered('patient', $patientId, ['status' => 'completed']);

        // Total prescriptions
        $prescCount   = $prescriptionModel->countByPatient($patientId);

        $pageTitle = 'My Dashboard – ' . APP_NAME;
        require_once __DIR__ . '/../views/dashboard/patient.php';
    }
}
