<?php

namespace App\Controllers\Dentist;

use App\Core\Auth;
use App\Core\View;

class WorkspaceController
{
    public function dashboard(): void
    {
        $this->renderPage(
            'Dentist Dashboard',
            'Overview of the dentist workspace and quick access to the main modules.',
            [
                [
                    'title' => 'Appointments',
                    'description' => 'Open the dentist appointment page.',
                    'link' => '/DentalClinic/public/dentist/appointments',
                    'link_label' => 'Open Appointments',
                ],
                [
                    'title' => 'Dental Records',
                    'description' => 'Open the dental records page.',
                    'link' => '/DentalClinic/public/dentist/dental-records',
                    'link_label' => 'Open Dental Records',
                ],
                [
                    'title' => 'Availability',
                    'description' => 'Manage your schedule and date availability.',
                    'link' => '/DentalClinic/public/dentist/availability',
                    'link_label' => 'Open Availability',
                ],
            ]
        );
    }

    public function patients(): void
    {
        $this->renderPage(
            'Patients',
            'This page is the dentist patient workspace entry. You can later connect it to assigned and treated patients.',
            [
                [
                    'title' => 'Dental Records',
                    'description' => 'Review dental records and patient charts.',
                    'link' => '/DentalClinic/public/dentist/dental-records',
                    'link_label' => 'Open Dental Records',
                ],
                [
                    'title' => 'Clinical Record',
                    'description' => 'Open the existing clinical record workflow.',
                    'link' => '/DentalClinic/public/dentist/clinical-record',
                    'link_label' => 'Open Clinical Record',
                ],
            ]
        );
    }

    public function appointments(): void
    {
        $this->renderPage(
            'Appointments',
            'This page is reserved for the dentist appointment list, queue, and today schedule view.',
            [
                [
                    'title' => 'Dashboard',
                    'description' => 'Go back to dentist dashboard.',
                    'link' => '/DentalClinic/public/dentist/dashboard',
                    'link_label' => 'Open Dashboard',
                ],
                [
                    'title' => 'Availability',
                    'description' => 'Manage your working schedule.',
                    'link' => '/DentalClinic/public/dentist/availability',
                    'link_label' => 'Open Availability',
                ],
            ]
        );
    }

    public function dentalRecords(): void
    {
        $this->renderPage(
            'Dental Records',
            'This page acts as the dentist record hub for chart access, examination, and treatment flow.',
            [
                [
                    'title' => 'Clinical Record',
                    'description' => 'Open the working clinical record page you already have.',
                    'link' => '/DentalClinic/public/dentist/clinical-record',
                    'link_label' => 'Open Clinical Record',
                ],
                [
                    'title' => 'Treatments',
                    'description' => 'Go to the treatments page.',
                    'link' => '/DentalClinic/public/dentist/treatments',
                    'link_label' => 'Open Treatments',
                ],
            ]
        );
    }

    public function treatments(): void
    {
        $this->renderPage(
            'Treatments',
            'This page is reserved for performed procedures, treatment entries, and charge encoding.',
            [
                [
                    'title' => 'Clinical Record',
                    'description' => 'Use the current clinical record flow for treatment encoding.',
                    'link' => '/DentalClinic/public/dentist/clinical-record',
                    'link_label' => 'Open Clinical Record',
                ],
                [
                    'title' => 'Follow-ups',
                    'description' => 'Proceed to follow-up planning.',
                    'link' => '/DentalClinic/public/dentist/followups',
                    'link_label' => 'Open Follow-ups',
                ],
            ]
        );
    }

    public function followUps(): void
    {
        $this->renderPage(
            'Follow-ups',
            'This page is reserved for dentist follow-up recommendations and next-visit planning.',
            [
                [
                    'title' => 'Treatments',
                    'description' => 'Go back to treatment workflow.',
                    'link' => '/DentalClinic/public/dentist/treatments',
                    'link_label' => 'Open Treatments',
                ],
            ]
        );
    }

    public function messages(): void
    {
        $this->renderPage(
            'Messages',
            'This page is reserved for dentist-side clinic and patient communication.',
            [
                [
                    'title' => 'Dashboard',
                    'description' => 'Return to the dashboard.',
                    'link' => '/DentalClinic/public/dentist/dashboard',
                    'link_label' => 'Open Dashboard',
                ],
            ]
        );
    }

    private function renderPage(string $pageTitle, string $pageSubtitle, array $cards = []): void
    {
        Auth::requireRole('dentist');

        View::render('dentist.workspace-page', [
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
            'cards' => $cards,
        ]);
    }
}