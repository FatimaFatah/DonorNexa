<?php

namespace DonorNexa\Controllers;

use DonorNexa\Services\CompatibilityService;
use DonorNexa\Services\StatsService;
use DonorNexa\Repositories\RequestRepository;

class PublicController extends BaseController
{
    public function home(): void
    {
        $this->render('public/home', [
            'pageTitle'   => 'Connect. Donate. Save Lives.',
            'activePage'  => 'home',
            'stats'       => StatsService::publicStats(),
            'emergencies' => RequestRepository::publicEmergencies(6),
        ]);
    }

    public function bloodGroups(): void
    {
        $this->render('public/blood_groups', [
            'pageTitle'  => 'Blood Groups',
            'activePage' => 'blood-groups',
            'matrix'     => CompatibilityService::matrix(),
        ]);
    }

    public function about(): void
    {
        $this->render('public/about', [
            'pageTitle'  => 'About',
            'activePage' => 'about',
        ]);
    }

    public function contact(): void
    {
        $this->render('public/contact', [
            'pageTitle'  => 'Contact',
            'activePage' => 'contact',
        ]);
    }

    public function registerChooser(): void
    {
        $this->render('public/register', [
            'pageTitle'  => 'Register',
            'activePage' => 'register',
        ]);
    }
}