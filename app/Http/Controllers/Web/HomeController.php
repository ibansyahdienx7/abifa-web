<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Traits\MyHelper;
use Illuminate\View\View;

class HomeController extends Controller
{
    use MyHelper;

    public function index(): View
    {
        $testimonials = Testimonial::approved()->latest()->take(12)->get();
        return view('layout.layout', ['currentRoute' => 'home', 'testimonials' => $testimonials]);
    }

    public function about(): View
    {
        return view('layout.layout', ['currentRoute' => 'about']);
    }

    public function features(): View
    {
        return view('layout.layout', ['currentRoute' => 'features']);
    }

    public function services(): View
    {
        return view('layout.layout', ['currentRoute' => 'services']);
    }

    public function serviceLims(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.lims']);
    }

    public function serviceGxp(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.gxp']);
    }

    public function serviceCsv(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.csv']);
    }

    public function serviceTraining(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.training']);
    }

    public function serviceCqv(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.cqv']);
    }

    public function servicePharmaceutical(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.pharmaceutical']);
    }

    public function serviceBiopharmaceutical(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.biopharmaceutical']);
    }

    public function serviceFoodBeverages(): View
    {
        return view('layout.layout', ['currentRoute' => 'services.food_beverages']);
    }

    public function landingLimsIndonesia(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.lims_indonesia']);
    }

    public function landingSoftwareLims(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.software_lims']);
    }

    public function landingImplementasiLims(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.implementasi_lims']);
    }

    public function landingKonsultasiLims(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.konsultasi_lims']);
    }

    public function landingLimsFarmasi(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.lims_farmasi']);
    }

    public function landingLimsPdam(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.lims_pdam']);
    }

    public function landingLimsFoodBeverage(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.lims_food_beverage']);
    }

    public function landingDataIntegrityLims(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.data_integrity_lims']);
    }

    public function landingGxpIndonesia(): View
    {
        return view('layout.layout', ['currentRoute' => 'landing.gxp_indonesia']);
    }

    public function pricing(): View
    {
        return view('layout.layout', ['currentRoute' => 'pricing']);
    }

    public function contact(): View
    {
        return view('layout.layout', ['currentRoute' => 'contact']);
    }

    public function legal(): View
    {
        return view('layout.layout', ['currentRoute' => 'legal']);
    }

    public function privacyPolicy(): View
    {
        return view('layout.layout', ['currentRoute' => 'privacy']);
    }

    public function cookie(): View
    {
        return view('layout.layout', ['currentRoute' => 'cookie']);
    }

    public function termsOfUse(): View
    {
        return view('layout.layout', ['currentRoute' => 'terms']);
    }
}
