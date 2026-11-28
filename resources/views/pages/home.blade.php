@extends('layouts.app')

@section('title', 'Deedwell Real Estate School')
@section('meta_description', 'Arizona pre-licensing and exam drills for Valley career-changers — clocked hours, practice exams, and broker-ready onboarding with ERP clarity from enrollment to license celebration.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Deedwell<br>Real Estate School</h1>
        <p>Arizona pre-licensing and exam drills for Valley career-changers — clocked hours, practice exams, and broker-ready onboarding with ERP clarity from enrollment to license celebration.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Enroll in pre-licensing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore licensing paths</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Deedwell offers salesperson pre-licensing, broker coursework, exam drill labs, live evening cohorts, post-license packages, and broker introduction nights across the Valley.</p>
        <div class="grid-3">
            @foreach([
                ['salesperson-prelicense','Pre-Licensing','Tracked hours and module quizzes.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['exam-drill-lab','Exam Drill Lab','Timed practice with domain analytics.','https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1600&q=80'],
                ['post-license-package','Post-License','First-year hours before busy season.','https://images.unsplash.com/photo-1560520031-3a4dc4e9de0c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Phoenix candidates choose Deedwell</h2>
        <p class="lede">A licensing school that treats hour logs, exam drills, and post-license plans as one student record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Hours you can prove</h3>
                <p>Attendance and module completion stay on the enrollment.</p>
            </div>
            <div class="panel">
                <h3>Exam drills that adapt</h3>
                <p>Weak domains drive the next practice set.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cohorts</h3>
                <p>Books, invoices, and broker intros stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Deedwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>188</strong> Active students</div>
                    <div class="metric"><strong>$124k</strong> Pipeline</div>
                    <div class="metric"><strong>27</strong> Exam labs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
