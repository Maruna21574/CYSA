<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Services\Library\CourseLibrary;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:install-library {organization : ID organizácie} {--refresh : Prepísať texty lekcií už nahratých kurzov najnovšími}')]
#[Description('Nahrá do firmy hotové kurzy s testami')]
class InstallCourseLibrary extends Command
{
    public function handle(CourseLibrary $library): int
    {
        $organization = Organization::find($this->argument('organization'));
        $author = $organization ? $library->authorFor($organization) : null;

        if (! $organization || ! $author) {
            $this->error('Organizácia neexistuje alebo nemá aktívneho administrátora ani školiteľa.');

            return self::FAILURE;
        }

        $this->info('Pridané kurzy: '.$library->install($organization, $author));

        if ($this->option('refresh')) {
            $this->info('Aktualizované lekcie: '.$library->refresh($organization));
        }

        return self::SUCCESS;
    }
}
