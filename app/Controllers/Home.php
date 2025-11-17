<?php

namespace App\Controllers;

use App\Models\ProfileModel;
use App\Models\EducationModel;
use App\Models\ExperienceModel;
use App\Models\SkillModel;
use App\Models\PortfolioModel; // Pastikan Model ini sudah dibuat

class Home extends BaseController
{
    // Properti untuk menyimpan instance Model
    protected $profileModel;
    protected $eduModel;
    protected $expModel;
    protected $skillModel;
    protected $portfolioModel;
    protected $myProfile;

    public function __construct()
    {
        // 1. Inisialisasi semua model
        $this->profileModel   = new ProfileModel();
        $this->eduModel       = new EducationModel();
        $this->expModel       = new ExperienceModel();
        $this->skillModel     = new SkillModel();
        $this->portfolioModel = new PortfolioModel();
        
        // 2. Ambil data profil utama (Global Data)
        // Data ini dipakai di sidebar/header semua halaman (Foto, Nama, Job Title)
        $this->myProfile = $this->profileModel->first();
    }

    public function index()
    {
        $data = [
            'title'      => 'Dashboard',
            'page'       => 'home', // Penanda menu aktif di sidebar
            'profile'    => $this->myProfile,
            
            // Data khusus Dashboard (Preview Skill & Pengalaman Terakhir)
            'top_skills' => $this->skillModel->orderBy('level', 'DESC')->findAll(3),
            'latest_exp' => $this->expModel->orderBy('year_start', 'DESC')->first()
        ];

        return view('home', $data);
    }

    public function experience()
    {
        $data = [
            'title'       => 'Experience Log',
            'page'        => 'experience',
            'profile'     => $this->myProfile,
            'experiences' => $this->expModel->orderBy('year_start', 'DESC')->findAll()
        ];

        return view('experience', $data);
    }

    public function education()
    {
        $data = [
            'title'      => 'Academic Database',
            'page'       => 'education',
            'profile'    => $this->myProfile,
            'educations' => $this->eduModel->orderBy('year_end', 'DESC')->findAll()
        ];

        return view('education', $data);
    }

    public function skills()
    {
        $data = [
            'title'   => 'Skill Matrix',
            'page'    => 'skills',
            'profile' => $this->myProfile,
            'skills'  => $this->skillModel->orderBy('level', 'DESC')->findAll()
        ];

        return view('skills', $data);
    }

    public function portfolio()
    {
        $data = [
            'title'     => 'Project Archives',
            'page'      => 'portfolio',
            'profile'   => $this->myProfile,
            'portfolio' => $this->portfolioModel->findAll()
        ];

        return view('portfolio', $data);
    }
}