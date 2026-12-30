<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use Prismelium\Controleur;

final class MentionsLegalesControleur extends Controleur
{
    public function index(): void
    {
        $this->render('mentions-legales');
    }
}
