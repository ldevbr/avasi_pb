<?php

namespace Tests\Feature;

use App\Settings\SystemSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BrandedOutputTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_pdf_base_layout_renders_brand(): void
    {
        app(SystemSettings::class)->fill(['site_name' => 'Acme Corp'])->save();
        $html = Blade::render("@extends('pdf.layouts.base')\n@section('content')<p>Body</p>@endsection");

        $this->assertStringContainsString('Acme Corp', $html);
        $this->assertNotEmpty(Pdf::loadHTML($html)->output());

    }
}
