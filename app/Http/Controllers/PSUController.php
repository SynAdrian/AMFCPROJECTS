<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PSUController extends Controller
{
    public function welcome() {
        return 'I am Adrian Mark Cabic, a student of PSU';
    }

    public function mission() {
        return 'The Pangasinan State University, shall provide a human-centric, resilient <br>
         , and sustainable quality education, research, and extension services, that will produce globally competitive <br>
          and morally upright individuals, who will contribute to the development of the province, region, and country.';
    }
    public function vision() {
        return 'To become a leading industry-driven State University in the ASEAN region by 2030';
    }
    public function EOMSPolicy() {
        return 'The Pangasinan State University shall be recognized as an ASEAN premier state university that provides quality education and satisfactory service delivery through instruction, research, extension and production.<br>
                We commit our expertise and resources to produce professionals who meet the expectations of the industry and other interested parties in the national and international community.<br>
                We shall continuously improve our operations through systems and process innovations guided by ethical, intellectual property and technology transfer standards in response to the changing educational,<br>
                scientific and technological developments for social responsiveness and in support of the institution’s strategic direction.';
    }
    public function student($name, $course) {
        return 'Student: '.$name.' Course: '.$course;
    }
}
