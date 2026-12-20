<?php

namespace App\Notifications;

use App\Models\Certificate;

class CertificateIssuedNotification extends CysaNotification
{
    public function __construct(public Certificate $certificate) {}

    public function title(): string
    {
        return __('Získali ste certifikát!');
    }

    public function body(): string
    {
        return __('Gratulujeme, splnili ste podmienky kurzu „:course“. Certifikát si môžete stiahnuť ako PDF.', [
            'course' => $this->certificate->course_title,
        ]);
    }

    public function url(): string
    {
        return route('employee.certificates.index');
    }

    public function icon(): string
    {
        return 'badge';
    }
}
