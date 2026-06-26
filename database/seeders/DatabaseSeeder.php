<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Section;
use App\Models\TerminalLine;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Achievement;
use App\Models\Language;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user — يُقرأ من .env إن وُجد، وإلا قيم افتراضية.
        // غيّر ADMIN_PASSWORD في .env قبل النشر، أو غيّر كلمة المرور من لوحة "My Account".
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'you@example.com')],
            [
                'name' => env('ADMIN_NAME', 'Your Name'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
                'is_admin' => true,
            ]
        );

        // ===== SERVICES =====
        $services = [
            [
                'icon' => '💻', 'sort_order' => 1,
                'title_en' => 'Web Application Development',
                'title_ar' => 'تطوير تطبيقات الويب',
                'title_de' => 'Webanwendungsentwicklung',
                'title_ckb' => 'گەشەپێدانی ئەپڵیکەیشنی وێب',
                'title_bad' => 'پێشڤەبرنا ئەپلیکەیشنێن وێبێ',
                'description_en' => 'Custom web applications built with C#, ASP.NET Core, and MySQL/SQL — including installment and payment tracking systems, registration systems, and document workflow tools.',
                'description_ar' => 'تطبيقات ويب مخصّصة مبنية بـ C# و ASP.NET Core و MySQL/SQL — تشمل أنظمة الأقساط وتتبّع المدفوعات وأنظمة التسجيل وأدوات سير العمل للمستندات.',
                'description_de' => 'Maßgeschneiderte Webanwendungen mit C#, ASP.NET Core und MySQL/SQL — einschließlich Raten- und Zahlungsverfolgungssystemen, Registrierungssystemen und Dokumenten-Workflow-Tools.',
                'description_ckb' => 'ئەپڵیکەیشنی وێبی تایبەت بە C#‎ و ASP.NET Core و MySQL/SQL — لەوانە سیستەمی قیست و شوێنکەوتنی پارەدان و سیستەمی تۆمارکردن و ئامرازەکانی کارکردنی بەڵگەنامە.',
                'description_bad' => 'ئەپلیکەیشنێن وێبێ یێن تایبەت ب C#، ASP.NET Core و MySQL/SQL هاتینە دروستکرن — ل ناڤدا سیستەمێن بەدواداچوونا قیست و پارەدانان، سیستەمێن تۆمارکرنێ و ئامرازێن ڕەوتا کارێ یا بەڵگەنامان.',
            ],
            [
                'icon' => '🛠️', 'sort_order' => 2,
                'title_en' => 'IT Support & System Administration',
                'title_ar' => 'الدعم التقني وإدارة الأنظمة',
                'title_de' => 'IT-Support & Systemadministration',
                'title_ckb' => 'پشتگیری IT و بەڕێوەبردنی سیستەم',
                'title_bad' => 'پشتگیریا IT و بەڕێڤەبرنا سیستەمان',
                'description_en' => 'Troubleshooting, Windows Server administration, Active Directory management, and day-to-day technical support for organizations and their staff.',
                'description_ar' => 'حل المشكلات، وإدارة Windows Server، وإدارة Active Directory، والدعم التقني اليومي للمؤسسات وموظفيها.',
                'description_de' => 'Fehlerbehebung, Windows-Server-Administration, Active-Directory-Verwaltung und täglicher technischer Support für Organisationen und ihre Mitarbeiter.',
                'description_ckb' => 'چارەسەرکردنی کێشە، بەڕێوەبردنی Windows Server، بەڕێوەبردنی Active Directory، و پشتگیری تەکنیکی ڕۆژانە بۆ ڕێکخراوەکان و ستافەکانیان.',
                'description_bad' => 'چارەسەرکرنا کێشەیان، بەڕێڤەبرنا Windows Server، بەڕێڤەبرنا Active Directory و پشتگیریا تەکنیکی یا ڕۆژانە بۆ دامەزراوە و کارمەندێن وان.',
            ],
            [
                'icon' => '🌐', 'sort_order' => 3,
                'title_en' => 'Digital Platform Administration',
                'title_ar' => 'إدارة المنصات الرقمية',
                'title_de' => 'Verwaltung digitaler Plattformen',
                'title_ckb' => 'بەڕێوەبردنی پلاتفۆرمە دیجیتاڵییەکان',
                'title_bad' => 'بەڕێڤەبرنا پلاتفۆرمێن دیجیتاڵ',
                'description_en' => 'Administration of Google Workspace and Moodle (Super Admin level), including account management, configuration, and end-user support.',
                'description_ar' => 'إدارة Google Workspace و Moodle (بمستوى Super Admin)، تشمل إدارة الحسابات والإعدادات ودعم المستخدمين.',
                'description_de' => 'Verwaltung von Google Workspace und Moodle (Super-Admin-Ebene), einschließlich Kontoverwaltung, Konfiguration und Endbenutzer-Support.',
                'description_ckb' => 'بەڕێوەبردنی Google Workspace و Moodle (لە ئاستی Super Admin)، لەوانە بەڕێوەبردنی هەژمار و ڕێکخستن و پشتگیری بەکارهێنەران.',
                'description_bad' => 'بەڕێڤەبرنا Google Workspace و Moodle (ل ئاستێ Super Admin)، ل ناڤدا بەڕێڤەبرنا هەژماران، ڕێکخستن و پشتگیریا بەکارهێنەران.',
            ],
            [
                'icon' => '⚙️', 'sort_order' => 4,
                'title_en' => 'Process Automation & Digital Systems',
                'title_ar' => 'أتمتة العمليات والأنظمة الرقمية',
                'title_de' => 'Prozessautomatisierung & digitale Systeme',
                'title_ckb' => 'ئۆتۆماسیۆنی پرۆسە و سیستەمە دیجیتاڵییەکان',
                'title_bad' => 'ئۆتۆماسیۆنا پرۆسەیان و سیستەمێن دیجیتاڵ',
                'description_en' => 'Designing and improving digital workflows — student registration, document routing, and tuition management systems that reduce manual work.',
                'description_ar' => 'تصميم وتحسين سير العمل الرقمي — تسجيل الطلاب وتوجيه المستندات وأنظمة إدارة الرسوم التي تقلّل العمل اليدوي.',
                'description_de' => 'Gestaltung und Verbesserung digitaler Arbeitsabläufe — Studentenregistrierung, Dokumentenweiterleitung und Studiengebühren-Verwaltungssysteme, die manuelle Arbeit reduzieren.',
                'description_ckb' => 'دیزاینکردن و باشترکردنی کارە دیجیتاڵییەکان — تۆمارکردنی خوێندکار و ئاراستەکردنی بەڵگەنامە و سیستەمی بەڕێوەبردنی کرێ کە کاری دەستی کەم دەکەنەوە.',
                'description_bad' => 'دیزاینکرن و باشترکرنا ڕەوتێن کارێ یێن دیجیتاڵ — تۆمارکرنا قوتابیان، ئاراستەکرنا بەڵگەنامان و سیستەمێن بەڕێڤەبرنا کرێیا خوێندنێ کو کارێ دەستی کێم دکەن.',
            ],
            [
                'icon' => '🤖', 'sort_order' => 5,
                'title_en' => 'AI & Computer Vision Solutions',
                'title_ar' => 'حلول الذكاء الاصطناعي ورؤية الحاسوب',
                'title_de' => 'KI- & Computer-Vision-Lösungen',
                'title_ckb' => 'چارەسەری AI و بینینی کۆمپیوتەر',
                'title_bad' => 'چارەسەریێن AI و بینینا کۆمپیوتەرێ',
                'description_en' => 'Practical AI projects including face-recognition attendance systems and YOLOv8-based smart traffic light control for emergency vehicles.',
                'description_ar' => 'مشاريع ذكاء اصطناعي عملية تشمل أنظمة حضور بالتعرّف على الوجه وتحكّم ذكي بإشارات المرور قائم على YOLOv8 لمركبات الطوارئ.',
                'description_de' => 'Praktische KI-Projekte einschließlich Anwesenheitssystemen mit Gesichtserkennung und YOLOv8-basierter intelligenter Ampelsteuerung für Einsatzfahrzeuge.',
                'description_ckb' => 'پرۆژەی AI پراکتیکی لەوانە سیستەمی ئامادەبوون بە ناسینەوەی ڕوو و کۆنترۆڵی زیرەکی چرای هاتووچۆ لەسەر بنەمای YOLOv8 بۆ ئۆتۆمبێلی فریاگوزاری.',
                'description_bad' => 'پرۆژەیێن AI یێن پراکتیکی، ل ناڤدا سیستەمێن ئامادەبوونێ ب ناسکرنا ڕووی و کۆنترۆلا زیرەک یا چرایێن هاتووچۆیێ ب بنەمایێ YOLOv8 بۆ ئۆتۆمبێلێن فریاگوزاری.',
            ],
            [
                'icon' => '🔌', 'sort_order' => 6,
                'title_en' => 'IoT & Embedded Systems',
                'title_ar' => 'إنترنت الأشياء والأنظمة المدمجة',
                'title_de' => 'IoT & eingebettete Systeme',
                'title_ckb' => 'IoT و سیستەمە جێگیرکراوەکان',
                'title_bad' => 'IoT و سیستەمێن چەسپاندی',
                'description_en' => 'Arduino-based robotics and embedded systems projects, including sensor integration and hand-controlled robotic arms.',
                'description_ar' => 'مشاريع روبوتات وأنظمة مدمجة قائمة على Arduino، تشمل دمج المستشعرات وأذرع روبوتية يتحكّم بها باليد.',
                'description_de' => 'Arduino-basierte Robotik- und Embedded-Systems-Projekte, einschließlich Sensorintegration und handgesteuerter Roboterarme.',
                'description_ckb' => 'پرۆژەی ڕۆبۆتیک و سیستەمی جێگیرکراو لەسەر بنەمای Arduino، لەوانە تێکەڵکردنی سێنسەر و باسکی ڕۆبۆتی کە بە دەست کۆنترۆڵ دەکرێت.',
                'description_bad' => 'پرۆژەیێن ڕۆبۆتیک و سیستەمێن چەسپاندی ب بنەمایێ Arduino، ل ناڤدا پێکڤەگرێدانا سێنسەران و بازکێن ڕۆبۆتی یێن ب دەستی دهێنە کۆنترۆلکرن.',
            ],
        ];
        foreach ($services as $service) {
            Service::create($service);
        }

        // ===== PROJECTS =====
        $projects = [
            [
                'tech_stack' => 'ASP.NET Core, MySQL', 'sort_order' => 1,
                'link' => 'https://github.com/yourusername/UniversityFeesApp-Portfolio',
                'title_en' => 'University Installments System',
                'title_ar' => 'نظام أقساط الجامعة',
                'title_de' => 'Universitäts-Ratensystem',
                'title_ckb' => 'سیستەمی قیستی زانکۆ',
                'title_bad' => 'سیستەمێ قیستێن زانکۆیێ',
                'description_en' => 'Web application for managing tuition fees in installments, including payment tracking and reporting support.',
                'description_ar' => 'تطبيق ويب لإدارة الرسوم الدراسية بالأقساط، يشمل تتبّع المدفوعات ودعم التقارير.',
                'description_de' => 'Webanwendung zur Verwaltung von Studiengebühren in Raten, einschließlich Zahlungsverfolgung und Berichterstattung.',
                'description_ckb' => 'ئەپڵیکەیشنی وێب بۆ بەڕێوەبردنی کرێی خوێندن بە قیست، لەوانە شوینکەوتنی پارەدان و پشتگیری ڕاپۆرت.',
                'description_bad' => 'ئەپلیکەیشنەکا وێبێ بۆ بەڕێڤەبرنا کرێیا خوێندنێ ب قیستان، ل ناڤدا بەدواداچوونا پارەدانان و پشتگیریا ڕاپۆرتان.',
            ],
            [
                'tech_stack' => 'ASP.NET', 'sort_order' => 2, 'link' => null,
                'title_en' => 'Traditional Attendance Management System',
                'title_ar' => 'نظام إدارة الحضور التقليدي',
                'title_de' => 'Traditionelles Anwesenheitsverwaltungssystem',
                'title_ckb' => 'سیستەمی بەڕێوەبردنی ئامادەبوونی نەریتی',
                'title_bad' => 'سیستەمێ بەڕێڤەبرنا ئامادەبوونا نەریتی',
                'description_en' => 'Attendance management system originally developed as a graduation project and later finalized for academic attendance recording and reporting.',
                'description_ar' => 'نظام إدارة حضور طُوّر أصلاً كمشروع تخرّج ثم اكتمل لتسجيل الحضور الأكاديمي وإعداد التقارير.',
                'description_de' => 'Anwesenheitsverwaltungssystem, ursprünglich als Abschlussprojekt entwickelt und später für die akademische Anwesenheitserfassung fertiggestellt.',
                'description_ckb' => 'سیستەمی بەڕێوەبردنی ئامادەبوون کە لە بنەڕەتدا وەک پرۆژەی دەرچوون گەشەی پێدرا و دواتر بۆ تۆمارکردنی ئامادەبوونی ئەکادیمی تەواو کرا.',
                'description_bad' => 'سیستەمێ بەڕێڤەبرنا ئامادەبوونێ کو سەرەتا وەک پرۆژەیا دەرچوونێ هاتە پێشڤەبرن و پاشی بۆ تۆمارکرنا ئامادەبوونا ئەکادیمی و دروستکرنا ڕاپۆرتان هاتە تەمامکرن.',
            ],
            [
                'tech_stack' => 'C#', 'sort_order' => 3, 'link' => null,
                'title_en' => 'Smart Document Management System',
                'title_ar' => 'نظام إدارة المستندات الذكي',
                'title_de' => 'Intelligentes Dokumentenmanagementsystem',
                'title_ckb' => 'سیستەمی زیرەکی بەڕێوەبردنی بەڵگەنامە',
                'title_bad' => 'سیستەمێ زیرەک یێ بەڕێڤەبرنا بەڵگەنامان',
                'description_en' => 'Application for secure management, routing, and tracking of official documents between university departments.',
                'description_ar' => 'تطبيق لإدارة وتوجيه وتتبّع المستندات الرسمية بشكل آمن بين أقسام الجامعة.',
                'description_de' => 'Anwendung zur sicheren Verwaltung, Weiterleitung und Verfolgung offizieller Dokumente zwischen Universitätsabteilungen.',
                'description_ckb' => 'ئەپڵیکەیشن بۆ بەڕێوەبردن و ئاراستەکردن و شوێنکەوتنی پارێزراوی بەڵگەنامە فەرمییەکان لە نێوان بەشەکانی زانکۆ.',
                'description_bad' => 'ئەپلیکەیشنەک بۆ بەڕێڤەبرن، ئاراستەکرن و بەدواداچوونا پاراستی یا بەڵگەنامێن فەرمی د ناڤبەرا بەشێن زانکۆیێ دا.',
            ],
            [
                'tech_stack' => 'Computer Vision, Python', 'sort_order' => 4, 'link' => null,
                'title_en' => 'Face Recognition Attendance System',
                'title_ar' => 'نظام حضور بالتعرّف على الوجه',
                'title_de' => 'Anwesenheitssystem mit Gesichtserkennung',
                'title_ckb' => 'سیستەمی ئامادەبوون بە ناسینەوەی ڕوو',
                'title_bad' => 'سیستەمێ ئامادەبوونێ ب ناسکرنا ڕووی',
                'description_en' => 'Automated student attendance using facial recognition to reduce manual processes.',
                'description_ar' => 'حضور طلابي آلي باستخدام التعرّف على الوجه لتقليل العمليات اليدوية.',
                'description_de' => 'Automatisierte Studentenanwesenheit mit Gesichtserkennung zur Reduzierung manueller Prozesse.',
                'description_ckb' => 'ئامادەبوونی خوێندکاری ئۆتۆماتیکی بە بەکارهێنانی ناسینەوەی ڕوو بۆ کەمکردنەوەی پرۆسە دەستییەکان.',
                'description_bad' => 'ئامادەبوونا ئۆتۆماتیکی یا قوتابیان ب بەکارهێنانا ناسکرنا ڕووی بۆ کێمکرنا پرۆسەیێن دەستی.',
            ],
            [
                'tech_stack' => 'AI, YOLOv8', 'sort_order' => 5,
                'link' => 'https://github.com/yourusername/SmartTrafficAI-Portfolio',
                'title_en' => 'Smart Traffic Light System',
                'title_ar' => 'نظام إشارات المرور الذكي',
                'title_de' => 'Intelligentes Ampelsystem',
                'title_ckb' => 'سیستەمی زیرەکی چرای هاتووچۆ',
                'title_bad' => 'سیستەمێ زیرەک یێ چرایێن هاتووچۆیێ',
                'description_en' => 'AI-based system that detects emergency vehicles and automatically controls traffic lights in real time.',
                'description_ar' => 'نظام قائم على الذكاء الاصطناعي يكتشف مركبات الطوارئ ويتحكّم بإشارات المرور تلقائياً في الوقت الفعلي.',
                'description_de' => 'KI-basiertes System, das Einsatzfahrzeuge erkennt und Ampeln automatisch in Echtzeit steuert.',
                'description_ckb' => 'سیستەمێکی بنەمای AI کە ئۆتۆمبێلی فریاگوزاری دەناسێتەوە و بە شێوەی ئۆتۆماتیکی چرای هاتووچۆ کۆنترۆڵ دەکات لە کاتی ڕاستەقینەدا.',
                'description_bad' => 'سیستەمەک ب بنەمایێ AI کو ئۆتۆمبێلێن فریاگوزاری دناسیت و چرایێن هاتووچۆیێ ب شێوەیەکێ ئۆتۆماتیکی و د دەمێ ڕاستەقینە دا کۆنترۆل دکەت.',
            ],
            [
                'tech_stack' => 'Arduino, Sensors', 'sort_order' => 6,
                'link' => 'https://github.com/yourusername/RoboticHand-Portfolio',
                'title_en' => 'Hand-Controlled Robotic Arm',
                'title_ar' => 'ذراع روبوتية يتحكّم بها باليد',
                'title_de' => 'Handgesteuerter Roboterarm',
                'title_ckb' => 'باسکی ڕۆبۆتی کە بە دەست کۆنترۆڵ دەکرێت',
                'title_bad' => 'بازکێ ڕۆبۆتی یێ ب دەستی دهێتە کۆنترۆلکرن',
                'description_en' => 'Robotics and embedded systems project using sensors, Arduino, and intelligent control concepts.',
                'description_ar' => 'مشروع روبوتات وأنظمة مدمجة باستخدام المستشعرات وArduino ومفاهيم التحكّم الذكي.',
                'description_de' => 'Robotik- und Embedded-Systems-Projekt mit Sensoren, Arduino und intelligenten Steuerungskonzepten.',
                'description_ckb' => 'پرۆژەی ڕۆبۆتیک و سیستەمی جێگیرکراو بە بەکارهێنانی سێنسەر و Arduino و چەمکەکانی کۆنترۆڵی زیرەک.',
                'description_bad' => 'پرۆژەیەکا ڕۆبۆتیک و سیستەمێن چەسپاندی ب بەکارهێنانا سێنسەران، Arduino و بیرۆکێن کۆنترۆلا زیرەک.',
            ],
            [
                'tech_stack' => 'C#, .NET', 'sort_order' => 7,
                'link' => 'https://github.com/yourusername/GymManagementSystem-Portfolio',
                'title_en' => 'Gym Management System',
                'title_ar' => 'نظام إدارة الصالة الرياضية',
                'title_de' => 'Fitnessstudio-Verwaltungssystem',
                'title_ckb' => 'سیستەمی بەڕێوەبردنی هۆڵی وەرزشی',
                'title_bad' => 'سیستەمێ بەڕێڤەبرنا هۆلا وەرزشێ',
                'description_en' => 'Desktop/web management system for a gym — handling members, subscriptions, and day-to-day operations.',
                'description_ar' => 'نظام إدارة سطح مكتب/ويب لصالة رياضية — يدير الأعضاء والاشتراكات والعمليات اليومية.',
                'description_de' => 'Desktop-/Web-Verwaltungssystem für ein Fitnessstudio — verwaltet Mitglieder, Abonnements und den täglichen Betrieb.',
                'description_ckb' => 'سیستەمی بەڕێوەبردنی دێسکتۆپ/وێب بۆ هۆڵی وەرزشی — بەڕێوەبردنی ئەندامان و بەشداریکردن و کارە ڕۆژانەکان.',
                'description_bad' => 'سیستەمێ بەڕێڤەبرنا دێسکتۆپ/وێب بۆ هۆلەکا وەرزشێ — بەڕێڤەبرنا ئەندامان، ئابۆنەیان و کارێن ڕۆژانە.',
            ],
            [
                'tech_stack' => 'Python, Computer Vision', 'sort_order' => 8,
                'link' => 'https://github.com/yourusername/HandControlledSnakeGame-Portfolio',
                'title_en' => 'Hand-Controlled Snake Game',
                'title_ar' => 'لعبة الثعبان بالتحكّم اليدوي',
                'title_de' => 'Handgesteuertes Snake-Spiel',
                'title_ckb' => 'یاری مار بە کۆنترۆڵی دەستی',
                'title_bad' => 'یاریا مارێ ب کۆنترۆلا دەستی',
                'description_en' => 'A classic Snake game controlled by hand gestures using a webcam and computer vision.',
                'description_ar' => 'لعبة الثعبان الكلاسيكية يتحكّم بها بإيماءات اليد باستخدام كاميرا ويب ورؤية الحاسوب.',
                'description_de' => 'Ein klassisches Snake-Spiel, gesteuert durch Handgesten mit Webcam und Computer Vision.',
                'description_ckb' => 'یاری ماری کلاسیکی کە بە ئاماژەی دەست کۆنترۆڵ دەکرێت بە بەکارهێنانی وێبکام و بینینی کۆمپیوتەر.',
                'description_bad' => 'یاریا کلاسیکی یا مارێ کو ب جوڵەیێن دەستی و ب بەکارهێنانا وێبکام و بینینا کۆمپیوتەرێ دهێتە کۆنترۆلکرن.',
            ],
            [
                'tech_stack' => 'Python, Computer Vision', 'sort_order' => 9,
                'link' => 'https://github.com/yourusername/TicTacToe-CV-Portfolio',
                'title_en' => 'TicTacToe with Computer Vision',
                'title_ar' => 'لعبة إكس-أو برؤية الحاسوب',
                'title_de' => 'Tic-Tac-Toe mit Computer Vision',
                'title_ckb' => 'یاری ئێکس-ئۆ بە بینینی کۆمپیوتەر',
                'title_bad' => 'یاریا TicTacToe ب بینینا کۆمپیوتەرێ',
                'description_en' => 'A Tic-Tac-Toe game that uses computer vision to detect moves in the real world.',
                'description_ar' => 'لعبة إكس-أو تستخدم رؤية الحاسوب لاكتشاف الحركات في العالم الحقيقي.',
                'description_de' => 'Ein Tic-Tac-Toe-Spiel, das Computer Vision nutzt, um Züge in der realen Welt zu erkennen.',
                'description_ckb' => 'یاری ئێکس-ئۆ کە بینینی کۆمپیوتەر بەکاردەهێنێت بۆ دۆزینەوەی جووڵەکان لە جیهانی ڕاستەقینەدا.',
                'description_bad' => 'یاریا TicTacToe کو بینینا کۆمپیوتەرێ بەکاردئینیت دا جوڵەیان د جیهانا ڕاستەقینە دا دەستنیشان بکەت.',
            ],
        ];
        foreach ($projects as $project) {
            Project::create($project);
        }

        // ===== ACTIVITIES =====
        $activities = [
            [
                'activity_date' => '2026-06-01',
                'title_en' => 'Completed practical training in Germany',
                'title_ar' => 'إتمام التدريب العملي في ألمانيا',
                'title_de' => 'Praktische Ausbildung in Deutschland abgeschlossen',
                'title_ckb' => 'تەواوکردنی ڕاهێنانی پراکتیکی لە ئەڵمانیا',
                'title_bad' => 'ڕاهێنانا پراکتیکی ل ئەڵمانیا هاتە تەمامکرن',
                'body_en' => 'Wrapped up intensive German language learning (A1 → A2) along with short practical training placements at STEGO Elektrotechnik GmbH and Bott GmbH.',
                'body_ar' => 'أنهيت تعلّم اللغة الألمانية المكثّف (A1 ← A2) إلى جانب تدريبات عملية قصيرة في STEGO Elektrotechnik GmbH و Bott GmbH.',
                'body_de' => 'Intensives Deutschlernen (A1 → A2) sowie kurze praktische Praktika bei STEGO Elektrotechnik GmbH und Bott GmbH abgeschlossen.',
                'body_ckb' => 'فێربوونی چڕی زمانی ئەڵمانی (A1 ← A2) تەواو کرا لەگەڵ ڕاهێنانی پراکتیکی کورت لە STEGO Elektrotechnik GmbH و Bott GmbH.',
                'body_bad' => 'فێربوونا چڕ یا زمانێ ئەڵمانی (A1 → A2) دگەل ستاژا پراکتیکی یا کورت ل STEGO Elektrotechnik GmbH و Bott GmbH هاتە تەمامکرن.',
            ],
            [
                'activity_date' => '2024-09-01',
                'title_en' => 'AI Center Coordinator role at Cihan University',
                'title_ar' => 'منصب منسّق مركز الذكاء الاصطناعي في جامعة جيهان',
                'title_de' => 'Rolle als KI-Zentrum-Koordinator an der Cihan-Universität',
                'title_ckb' => 'پۆستی هەماهەنگکاری ناوەندی AI لە زانکۆی جیهان',
                'title_bad' => 'پۆستێ کۆئۆردیناتۆرێ ناڤەندا AI ل زانکۆیا جیهان',
                'body_en' => 'Coordinating AI-related initiatives and IT systems, including Student Registration, Tuition Installment Management, and Document Workflow systems.',
                'body_ar' => 'تنسيق المبادرات المتعلّقة بالذكاء الاصطناعي وأنظمة تقنية المعلومات، بما فيها تسجيل الطلاب وإدارة الأقساط وأنظمة سير عمل المستندات.',
                'body_de' => 'Koordination von KI-bezogenen Initiativen und IT-Systemen, einschließlich Studentenregistrierung, Ratenverwaltung und Dokumenten-Workflow-Systemen.',
                'body_ckb' => 'هەماهەنگکردنی دەستپێشخەرییە پەیوەستەکان بە AI و سیستەمی IT، لەوانە تۆمارکردنی خوێندکار و بەڕێوەبردنی قیست و سیستەمی کارکردنی بەڵگەنامە.',
                'body_bad' => 'هەماهەنگکرنا دەستپێشخەریێن گرێدای AI و سیستەمێن IT، ل ناڤدا تۆمارکرنا قوتابیان، بەڕێڤەبرنا قیستان و سیستەمێن ڕەوتا کارێ یا بەڵگەنامان.',
            ],
        ];
        foreach ($activities as $activity) {
            Activity::create($activity);
        }

        // ===== EXPERIENCES =====
        $experiences = [
            [
                'date_range' => '09/2024 – 02/2026',
                'org' => 'Cihan University, Duhok, Iraq',
                'sort_order' => 1,
                'title_en' => 'AI Center Coordinator | IT Specialist',
                'title_ar' => 'منسّق مركز الذكاء الاصطناعي | أخصائي تقنية معلومات',
                'title_de' => 'KI-Zentrum-Koordinator | IT-Spezialist',
                'title_ckb' => 'هەماهەنگکاری ناوەندی AI | پسپۆڕی IT',
                'title_bad' => 'کۆئۆردیناتۆرێ ناڤەندا AI | پسپۆڕێ IT',
                'desc_en' => 'Supported university digital systems (Student Registration, Tuition Installments, Document Workflow), administered Google Workspace, served as Moodle Super Administrator, and contributed to web development, automation, and AIoT projects.',
                'desc_ar' => 'دعم الأنظمة الرقمية الجامعية (تسجيل الطلاب، الأقساط، سير عمل المستندات)، وإدارة Google Workspace، والعمل كمشرف Moodle، والمساهمة في تطوير الويب والأتمتة ومشاريع AIoT.',
                'desc_de' => 'Unterstützung digitaler Universitätssysteme (Studentenregistrierung, Raten, Dokumenten-Workflow), Verwaltung von Google Workspace, Moodle-Super-Administrator und Mitarbeit an Webentwicklung, Automatisierung und AIoT-Projekten.',
                'desc_ckb' => 'پشتگیری سیستەمە دیجیتاڵییەکانی زانکۆ (تۆمارکردنی خوێندکار، قیست، کارکردنی بەڵگەنامە)، بەڕێوەبردنی Google Workspace، سوپەر ئەدمینی Moodle، و بەشداری لە گەشەپێدانی وێب و ئۆتۆماسیۆن و پرۆژەی AIoT.',
                'desc_bad' => 'پشتگیریا سیستەمێن دیجیتاڵ یێن زانکۆیێ (تۆمارکرنا قوتابیان، قیست، ڕەوتا کارێ یا بەڵگەنامان)، بەڕێڤەبرنا Google Workspace، کارکرن وەک Super Admin یێ Moodle و بەشداربوون د پێشڤەبرنا وێبێ، ئۆتۆماسیۆن و پرۆژەیێن AIoT دا.',
            ],
            [
                'date_range' => '08/2023 – 08/2024',
                'org' => 'Cihan University, Duhok, Iraq',
                'sort_order' => 2,
                'title_en' => 'IT Assistant | Assistant Programmer (Part-Time)',
                'title_ar' => 'مساعد تقنية معلومات | مبرمج مساعد (دوام جزئي)',
                'title_de' => 'IT-Assistent | Assistenz-Programmierer (Teilzeit)',
                'title_ckb' => 'یاریدەدەری IT | یاریدەدەری بەرنامەساز (پارت تایم)',
                'title_bad' => 'هاریکارێ IT | بەرنامەسازێ هاریکار (Part-Time)',
                'desc_en' => 'Supported development of technical applications, performed troubleshooting and technical support, assisted students/staff with Moodle, and contributed to technical documentation.',
                'desc_ar' => 'دعم تطوير التطبيقات التقنية، وحل المشكلات والدعم التقني، ومساعدة الطلاب والموظفين في Moodle، والمساهمة في التوثيق التقني.',
                'desc_de' => 'Unterstützung bei der Entwicklung technischer Anwendungen, Fehlerbehebung und technischer Support, Hilfe für Studenten/Mitarbeiter mit Moodle und Mitarbeit an technischer Dokumentation.',
                'desc_ckb' => 'پشتگیری گەشەپێدانی ئەپڵیکەیشنی تەکنیکی، چارەسەرکردنی کێشە و پشتگیری تەکنیکی، یارمەتیدانی خوێندکار و ستاف لە Moodle، و بەشداری لە بەڵگەنامەی تەکنیکی.',
                'desc_bad' => 'پشتگیریا پێشڤەبرنا ئەپلیکەیشنێن تەکنیکی، چارەسەرکرنا کێشەیان و پشتگیریا تەکنیکی، هاریکاریا قوتابی و کارمەندان د Moodle دا و بەشداربوون د بەڵگەنامەکرنا تەکنیکی دا.',
            ],
            [
                'date_range' => '07/2023 – 08/2023',
                'org' => 'Newroz Telecom, Duhok, Iraq',
                'sort_order' => 3,
                'title_en' => 'Summer Intern — Telecom, Networking & Fiber',
                'title_ar' => 'متدرّب صيفي — الاتصالات والشبكات والألياف',
                'title_de' => 'Sommerpraktikant — Telekom, Netzwerke & Glasfaser',
                'title_ckb' => 'خۆبەخشی هاوین — تەلەکۆم، نێتۆرک و فایبەر',
                'title_bad' => 'ستاژیەرێ هاڤینێ — تەلەکۆم، تۆڕ و فایبەر',
                'desc_en' => 'Gained practical exposure to telecom, networking, and fiber infrastructure, including field operations and server environment basics.',
                'desc_ar' => 'اكتساب خبرة عملية في الاتصالات والشبكات والبنية التحتية للألياف، بما في ذلك العمليات الميدانية وأساسيات بيئة الخوادم.',
                'desc_de' => 'Praktische Erfahrung in Telekommunikation, Netzwerken und Glasfaserinfrastruktur, einschließlich Feldarbeit und Server-Grundlagen.',
                'desc_ckb' => 'بەدەستهێنانی ئەزموونی پراکتیکی لە تەلەکۆم و نێتۆرک و ژێرخانی فایبەر، لەوانە کارە مەیدانییەکان و بنەماکانی ژینگەی سێرڤەر.',
                'desc_bad' => 'ب دەستڤەئینانا ئەزموونا پراکتیکی د تەلەکۆم، تۆڕ و ژێرخانا فایبەرێ دا، ل ناڤدا کارێن مەیدانی و بنەمایێن ژینگەها سێرڤەران.',
            ],
            [
                'date_range' => '02/2026 – 06/2026',
                'org' => 'STEGO Elektrotechnik GmbH & Bott GmbH',
                'sort_order' => 4,
                'title_en' => 'International Experience — Germany',
                'title_ar' => 'خبرة دولية — ألمانيا',
                'title_de' => 'Internationale Erfahrung — Deutschland',
                'title_ckb' => 'ئەزموونی نێودەوڵەتی — ئەڵمانیا',
                'title_bad' => 'ئەزموونا نێودەوڵەتی — ئەڵمانیا',
                'desc_en' => 'Intensive German learning (A1 → A2) and practical training placements with workplace observation and specialization-related tasks.',
                'desc_ar' => 'تعلّم ألماني مكثّف (A1 ← A2) وتدريبات عملية مع ملاحظة بيئة العمل ومهام متعلّقة بالتخصّص.',
                'desc_de' => 'Intensives Deutschlernen (A1 → A2) und praktische Praktika mit Arbeitsplatzbeobachtung und fachbezogenen Aufgaben.',
                'desc_ckb' => 'فێربوونی چڕی ئەڵمانی (A1 ← A2) و ڕاهێنانی پراکتیکی لەگەڵ تێبینی شوێنی کار و ئەرکە پەیوەستەکان بە پسپۆڕی.',
                'desc_bad' => 'فێربوونا چڕ یا زمانێ ئەڵمانی (A1 → A2) و ستاژا پراکتیکی دگەل چاڤدێریا ژینگەها کار و ئەرکێن گرێدای پسپۆریێ.',
            ],
        ];
       foreach ($experiences as $exp) {
            Experience::create($exp);
        }

        // ===== SKILLS =====
        $skillNames = ['C#','ASP.NET Core','Python','C++','SQL/MySQL','REST APIs','Windows Server','Active Directory','Moodle','Google Workspace'];
        foreach ($skillNames as $i => $name) {
            Skill::create(['name' => $name, 'sort_order' => $i + 1]);
        }

        // ===== SETTINGS (Hero / About / Social) =====
        // مساعد: يبني JSON للقيم المترجَمة [en, ar, de, ckb, bad]
        $tr = fn($en, $ar, $de, $ckb, $bad) => json_encode(
            ['en' => $en, 'ar' => $ar, 'de' => $de, 'ckb' => $ckb, 'bad' => $bad],
            JSON_UNESCAPED_UNICODE
        );

        $settings = [
            // ----- Branding -----
            ['key' => 'site_logo', 'is_translatable' => false, 'value' => '~/hasan'],
            ['key' => 'site_name', 'is_translatable' => false, 'value' => 'Your Name'],
            // ----- Hero -----
            ['key' => 'hero_role', 'is_translatable' => true, 'value' => $tr(
                'Software Developer · IT Support · Digital Systems',
                'مطوّر برمجيات · دعم تقني · أنظمة رقمية',
                'Softwareentwickler · IT-Support · Digitale Systeme',
                'گەشەپێدەری سۆفتوێر · پشتگیری IT · سیستەمی دیجیتاڵ',
                'پەرەپێدەری نەرمەواڵە · پشتگیریا IT · سیستەمێن دیجیتاڵ'
            )],
            ['key' => 'hero_title', 'is_translatable' => true, 'value' => $tr(
                "Hi, I'm [Your Name] — I build digital systems that make work simpler.",
                'مرحباً، أنا [اسمك] — أبني أنظمة رقمية تجعل العمل أبسط.',
                'Hallo, ich bin [Your Name] — ich entwickle digitale Systeme, die Arbeit einfacher machen.',
                'سڵاو، من [ناوت]م — سیستەمی دیجیتاڵ دروست دەکەم کە کار ئاسانتر دەکات.',
                'سلاڤ، ئەز [ناڤێ تە]م — ئەز سیستەمێن دیجیتاڵ دروست دکەم کو کاران ئاسانتر دکەن.'
            )],
            ['key' => 'hero_subtitle', 'is_translatable' => true, 'value' => $tr(
                'Computer Science graduate based in Duhok, Iraq — available for opportunities in Erbil, remote work, and relocation. I design and support web applications, university digital systems, and intelligent technical solutions.',
                'خريج علوم حاسوب مقيم في دهوك، العراق — متاح لفرص في أربيل والعمل عن بُعد والانتقال. أصمّم وأدعم تطبيقات الويب والأنظمة الرقمية الجامعية والحلول التقنية الذكية.',
                'Informatik-Absolvent in Duhok, Irak — verfügbar für Möglichkeiten in Erbil, Remote-Arbeit und Umzug. Ich entwickle und betreue Webanwendungen, digitale Universitätssysteme und intelligente technische Lösungen.',
                'دەرچووی زانستی کۆمپیوتەر، نیشتەجێ لە دهۆک، عێراق — ئامادە بۆ دەرفەت لە هەولێر و کاری دوور و گواستنەوە. ئەپڵیکەیشنی وێب و سیستەمی دیجیتاڵی زانکۆ و چارەسەری تەکنیکی زیرەک دیزاین و پشتگیری دەکەم.',
                'ئەز دەرچووی زانستێن کۆمپیوتەرێ مە ل دهۆک، عێراق — ئامادە بۆ دەرفەتان ل هەولێرێ، کارێ ژ دویرڤە و گوهەستنێ. ئەز ئەپلیکەیشنێن وێبێ، سیستەمێن دیجیتاڵ یێن زانکۆیێ و چارەسەریێن تەکنیکی یێن زیرەک دیزاین دکەم و پشتگیریا وان دکەم.'
            )],
            ['key' => 'hero_availability', 'is_translatable' => true, 'value' => $tr(
                'Available for full-time roles · Duhok · Erbil · Remote · Open to relocation',
                'متاح لوظائف بدوام كامل · دهوك · أربيل · عن بُعد · مستعد للانتقال',
                'Verfügbar für Vollzeitstellen · Duhok · Erbil · Remote · Umzugsbereit',
                'ئامادە بۆ پۆستی فول-تایم · دهۆک · هەولێر · دوور · ئامادە بۆ گواستنەوە',
                'ئامادە بۆ پۆستێن فول-تایم · دهۆک · هەولێر · ژ دویرڤە · ئامادە بۆ گوهەستنێ'
            )],
            // ----- About -----
            ['key' => 'about_p1', 'is_translatable' => true, 'value' => $tr(
                'Computer Science graduate and former AI Center Coordinator with hands-on experience in software development, university digital systems, IT support, Google Workspace administration, Moodle administration, process automation, AI, computer vision, and IoT solutions.',
                'خريج علوم حاسوب ومنسّق سابق لمركز الذكاء الاصطناعي، بخبرة عملية في تطوير البرمجيات والأنظمة الرقمية الجامعية والدعم التقني وإدارة Google Workspace و Moodle وأتمتة العمليات والذكاء الاصطناعي ورؤية الحاسوب وحلول إنترنت الأشياء.',
                'Informatik-Absolvent und ehemaliger KI-Zentrum-Koordinator mit praktischer Erfahrung in Softwareentwicklung, digitalen Universitätssystemen, IT-Support, Google-Workspace- und Moodle-Administration, Prozessautomatisierung, KI, Computer Vision und IoT-Lösungen.',
                'دەرچووی زانستی کۆمپیوتەر و هەماهەنگکاری پێشووی ناوەندی AI، بە ئەزموونی پراکتیکی لە گەشەپێدانی سۆفتوێر، سیستەمی دیجیتاڵی زانکۆ، پشتگیری IT، بەڕێوەبردنی Google Workspace و Moodle، ئۆتۆماسیۆنی پرۆسە، AI، بینینی کۆمپیوتەر و چارەسەری IoT.',
                'دەرچووی زانستێن کۆمپیوتەرێ و هەماهەنگکارێ بەری AI، ب ئەزموونا پراکتیکی د پەرەپێدانا نەرمەواڵە، سیستەمێن دیجیتاڵ یێن زانکۆیێ، پشتگیریا IT، بەڕێڤەبرنا Google Workspace و Moodle، ئۆتۆماسیۆنا پرۆسەیان، AI، بینینا کۆمپیوتەرێ و چارەسەریێن IoT دا.'
            )],
            ['key' => 'about_p2', 'is_translatable' => true, 'value' => $tr(
                'During my work at Cihan University, I supported systems covering student registration, tuition installments, document workflows, university email accounts, and daily technical operations.',
                'خلال عملي في جامعة جيهان، دعمت أنظمة تشمل تسجيل الطلاب والأقساط الدراسية وسير عمل المستندات وحسابات البريد الجامعي والعمليات التقنية اليومية.',
                'Während meiner Arbeit an der Cihan-Universität betreute ich Systeme für Studentenregistrierung, Studiengebührenraten, Dokumenten-Workflows, universitäre E-Mail-Konten und den täglichen technischen Betrieb.',
                'لە کاتی کارکردنم لە زانکۆی جیهان، پشتگیری سیستەمەکانم کرد کە تۆمارکردنی خوێندکار، قیستی خوێندن، ڕەوتی بەڵگەنامە، هەژماری ئیمەیلی زانکۆ و کارە تەکنیکییە ڕۆژانەکانی دەگرتەوە.',
                'د دەمێ کارکرنا من ل زانکۆیا جیهان، من پشتگیریا سیستەمان کر یێن کو تۆمارکرنا قوتابیان، قیستێن خوێندنێ، ڕەوتا بەڵگەنامان، هەژمارێن ئیمەیلا زانکۆیێ و کارێن تەکنیکی یێن ڕۆژانە دگرتنە خۆ.'
            )],
            // ----- Social (no translation) -----
            ['key' => 'social_email',    'is_translatable' => false, 'value' => 'you@example.com'],
            ['key' => 'social_phone',    'is_translatable' => false, 'value' => '+1234567890'],
            ['key' => 'social_linkedin', 'is_translatable' => false, 'value' => 'https://www.linkedin.com/in/yourprofile/'],
            ['key' => 'social_github',   'is_translatable' => false, 'value' => 'https://github.com/yourusername'],
        ];
        foreach ($settings as $s) {
            Setting::create($s);
        }

        // ===== EDUCATION =====
        Education::create([
            'date_range' => '2020 – 2024',
            'institution' => 'Cihan University – Duhok, Iraq',
            'sort_order' => 1,
            'degree_en' => 'Bachelor of Science in Computer Science',
            'degree_ar' => 'بكالوريوس علوم الحاسوب',
            'degree_de' => 'Bachelor of Science in Informatik',
            'degree_ckb' => 'بەکالۆریۆس لە زانستی کۆمپیوتەر',
            'degree_bad' => 'بەکالۆریۆس د زانستێن کۆمپیوتەرێ دا',
            'desc_en' => 'Graduated among the top three students in the 2024 class. Completed academic and technical projects in web development, artificial intelligence, computer vision, IoT, and digital automation. The degree has been officially evaluated by the German Central Office for Foreign Education (ZAB) as comparable to a German bachelor’s degree.',
            'desc_ar' => 'تخرّجت ضمن الثلاثة الأوائل في دفعة 2024. أنجزت مشاريع أكاديمية وتقنية في تطوير الويب والذكاء الاصطناعي ورؤية الحاسوب وإنترنت الأشياء والأتمتة الرقمية. الشهادة مُعادَلة رسمياً من المكتب المركزي الألماني للتعليم الأجنبي (ZAB) كمكافئة لبكالوريوس ألماني.',
            'desc_de' => 'Abschluss unter den besten drei Studierenden des Jahrgangs 2024. Akademische und technische Projekte in Webentwicklung, KI, Computer Vision, IoT und digitaler Automatisierung. Der Abschluss wurde von der ZAB offiziell als einem deutschen Bachelor gleichwertig bewertet.',
            'desc_ckb' => 'لە نێو سێ خوێندکاری باشی پۆلی 2024 دەرچووم. پرۆژەی ئەکادیمی و تەکنیکی لە گەشەپێدانی وێب، AI، بینینی کۆمپیوتەر، IoT و ئۆتۆماسیۆن جێبەجێ کرد. بڕوانامەکە بە فەرمی لەلایەن ZAB ـی ئەڵمانی هاوتای بەکالۆریۆسی ئەڵمانی هەژمار کراوە.',
            'desc_bad' => 'ئەز د نێو سێ خوێندکارێن باشتر یێن پۆلا 2024 دا دەرچووم. پرۆژەیێن ئەکادیمی و تەکنیکی د گەشەپێدانا وێبێ، AI، بینینا کۆمپیوتەرێ، IoT و ئۆتۆماسیۆنێ دا ئەنجام دان. بروانامە ب فەرمی ژلایێ ZAB یا ئەڵمانی وەک هاوتایا بەکالۆریۆسا ئەڵمانی هاتییە هەژمارتن.',
        ]);

        // ===== CERTIFICATIONS =====
        $certs = [
            ['Windows Server 2025 Administration', 'Udemy', '2026'],
            ['SAP ERP with Practice', 'Udemy', '2026'],
            ['Goethe-Zertifikat A1: Start Deutsch 1', 'Goethe-Institut', ''],
            ['English Language Certificate — CEFR B1–B2', '', ''],
            ['C# .NET Core 8 Masterclass with MS SQL', 'Udemy', ''],
            ['Artificial Intelligence A–Z', 'Udemy', ''],
            ['Python: From Zero to Hero', 'Udemy', ''],
            ['Complete Arduino Course for Beginners', 'Udemy', ''],
        ];
        foreach ($certs as $i => $c) {
            Certification::create([
                'name_en' => $c[0], 'name_ar' => $c[0], 'name_de' => $c[0], 'name_ckb' => $c[0], 'name_bad' => $c[0],
                'issuer' => $c[1], 'year' => $c[2], 'sort_order' => $i + 1,
            ]);
        }

        // ===== ACHIEVEMENTS =====
        $achs = [
            [
                'Graduated among the top three students in the Computer Science class of 2024.',
                'التخرّج ضمن الثلاثة الأوائل في دفعة علوم الحاسوب 2024.',
                'Abschluss unter den besten drei Studierenden des Informatik-Jahrgangs 2024.',
                'دەرچوون لە نێو سێ خوێندکاری باشی پۆلی زانستی کۆمپیوتەر 2024.',
                'دەرچوون د نێو سێ خوێندکارێن باشتر یێن پۆلا زانستێن کۆمپیوتەرێ 2024 دا.',
            ],
            [
                'Achieved third place in an Embedded Systems Technology and IoT competition at Cihan Institute – Erbil.',
                'المركز الثالث في مسابقة الأنظمة المدمجة وإنترنت الأشياء في معهد جيهان – أربيل.',
                'Dritter Platz bei einem Wettbewerb für Embedded Systems und IoT am Cihan-Institut – Erbil.',
                'دەستکەوتنی پلەی سێیەم لە پێشبڕکێی سیستەمە جێگیرکراوەکان و IoT لە پەیمانگای جیهان – هەولێر.',
                'بدەستڤەئینانا پلا سێیێ د پێشبڕکێیا سیستەمێن چەسپاندی و IoT دا ل پەیمانگەها جیهان – هەولێر.',
            ],
            [
                'Ranked 218th among more than 500 international participants in a Codeforces competition organized by Odoo.',
                'المرتبة 218 بين أكثر من 500 مشارك دولي في مسابقة Codeforces نظّمتها Odoo.',
                'Platz 218 unter mehr als 500 internationalen Teilnehmern in einem von Odoo organisierten Codeforces-Wettbewerb.',
                'پلەی 218 لە نێو زیاتر لە 500 بەشداربووی نێودەوڵەتی لە پێشبڕکێی Codeforces کە Odoo ڕێکی خست.',
                'پلا 218 د نێو زێدەتر ژ 500 بەشداربووێن نێودەوڵەتی دا د پێشبڕکێیا Codeforces یا Odoo ڕێکخستی.',
            ],
            [
                'Computer Science degree officially recognized in Germany through ZAB evaluation.',
                'شهادة علوم الحاسوب معترف بها رسمياً في ألمانيا عبر تقييم ZAB.',
                'Informatik-Abschluss in Deutschland durch ZAB-Bewertung offiziell anerkannt.',
                'بڕوانامەی زانستی کۆمپیوتەر بە فەرمی لە ئەڵمانیا لە ڕێگەی هەڵسەنگاندنی ZAB ناسراوە.',
                'بروانامەیا زانستێن کۆمپیوتەرێ ب فەرمی ل ئەڵمانیا ب رێکا هەلسەنگاندنا ZAB هاتییە ناسین.',
            ],
        ];
        foreach ($achs as $i => $a) {
            Achievement::create([
                'text_en' => $a[0], 'text_ar' => $a[1], 'text_de' => $a[2], 'text_ckb' => $a[3], 'text_bad' => $a[4],
                'sort_order' => $i + 1,
            ]);
        }

        // ===== LANGUAGES =====
        $langs = [
            [
                ['Kurdish','الكردية','Kurdisch','کوردی','کوردی'],
                ['Native','اللغة الأم','Muttersprache','زمانی دایک','زمانێ دایکێ'],
            ],
            [
                ['Arabic','العربية','Arabisch','عەرەبی','عەرەبی'],
                ['Fluent','بطلاقة','Fließend','زۆر باش','زۆر باش'],
            ],
            [
                ['English','الإنجليزية','Englisch','ئینگلیزی','ئینگلیزی'],
                ['B1–B2','B1–B2','B1–B2','B1–B2','B1–B2'],
            ],
            [
                ['German','الألمانية','Deutsch','ئەڵمانی','ئەڵمانی'],
                ['A1 Certified, A2 coursework completed','A1 معتمدة، وإكمال دورات A2','A1 zertifiziert, A2-Kurse abgeschlossen','A1 بڕوانامەدار، خولی A2 تەواوکراو','A1 بروانامەدار، خولا A2 تەمامکری'],
            ],
        ];
        foreach ($langs as $i => $L) {
            [$n, $lv] = $L;
            Language::create([
                'name_en' => $n[0], 'name_ar' => $n[1], 'name_de' => $n[2], 'name_ckb' => $n[3], 'name_bad' => $n[4],
                'level_en' => $lv[0], 'level_ar' => $lv[1], 'level_de' => $lv[2], 'level_ckb' => $lv[3], 'level_bad' => $lv[4],
                'sort_order' => $i + 1,
            ]);
        }



        // ===== SECTIONS (show/hide + order) =====
        $sectionList = [
            ['hero', 'Hero'],
            ['about', 'About'],
            ['services', 'Services / Expertise'],
            ['projects', 'Projects'],
            ['experience', 'Experience'],
            ['education', 'Education'],
            ['certifications', 'Certifications'],
            ['achievements', 'Achievements'],
            ['languages', 'Languages'],
            ['activities', 'Activities'],
            ['contact', 'Contact'],
        ];
        foreach ($sectionList as $i => $sec) {
            Section::create([
                'key' => $sec[0], 'label' => $sec[1],
                'is_visible' => true, 'sort_order' => $i + 1,
            ]);
        }

        // ===== TERMINAL LINES =====
        $termLines = [
            ['cmd', 'whoami'],
            ['output', 'Your Name — Software Developer & IT Systems Specialist'],
            ['gap', ''],
            ['cmd', 'cat philosophy.js'],
            ['output', 'function buildFuture(tech) {'],
            ['output', '  if (tech.applied()) {'],
            ['output', '    life.complexity -= friction;'],
            ['output', '    work.speed      += automation;'],
            ['output', '    return "a simpler, smarter day";'],
            ['output', '  } else {'],
            ['output', '    return tech.learn();'],
            ['output', '  }'],
            ['output', '}'],
            ['gap', ''],
            ['cmd', 'node philosophy.js'],
            ['output', 'a simpler, smarter day'],
            ['gap', ''],
            ['cmd', 'echo $STATUS'],
            ['output', 'Available for new opportunities · Open to relocation'],
        ];
        foreach ($termLines as $i => $tl) {
            TerminalLine::create([
                'type' => $tl[0], 'content' => $tl[1], 'sort_order' => $i + 1,
            ]);
        }


        // ===== UI LABELS (تسميات الواجهة، مترجَمة، متغيّرة من الأدمن) =====
        $uiLabels = [
            'ui_error_404_title' => ['en' => 'Page not found', 'ar' => 'الصفحة غير موجودة', 'de' => 'Seite nicht gefunden', 'ckb' => 'پەڕە نەدۆزرایەوە', 'bad' => 'پەڕە نەهاتە دیتن'],
            'ui_error_404_text' => ['en' => 'The page you are looking for does not exist or has been moved.', 'ar' => 'الصفحة التي تبحث عنها غير موجودة أو تم نقلها.', 'de' => 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'ckb' => 'ئەو پەڕەیەی بەدوایدا دەگەڕێیت بوونی نییە یان گواستراوەتەوە.', 'bad' => 'ئەو پەڕەیا تو لێ دگەڕیی نینە یان هاتییە گواستن.'],
            'ui_error_404_home' => ['en' => 'Back to home', 'ar' => 'العودة للرئيسية', 'de' => 'Zur Startseite', 'ckb' => 'گەڕانەوە بۆ ماڵەوە', 'bad' => 'زڤڕین بۆ ماڵێ'],
            'ui_role' => ['en' => 'Software Developer · IT Support · Digital Systems', 'ar' => 'مطوّر برمجيات · دعم تقني · أنظمة رقمية', 'de' => 'Softwareentwickler · IT-Support · Digitale Systeme', 'ckb' => 'گەشەپێدەری سۆفتوێر · پشتگیری IT · سیستەمی دیجیتاڵ', 'bad' => 'پەرەپێدەری نەرمەواڵە · پشتگیریا IT · سیستەمێن دیجیتاڵ'],
            'ui_nav_about' => ['en' => 'About', 'ar' => 'نبذة', 'de' => 'Über mich', 'ckb' => 'دەربارە', 'bad' => 'دەربارەی من'],
            'ui_nav_services' => ['en' => 'Services', 'ar' => 'الخدمات', 'de' => 'Leistungen', 'ckb' => 'خزمەتگوزارییەکان', 'bad' => 'خزمەت'],
            'ui_nav_projects' => ['en' => 'Projects', 'ar' => 'المشاريع', 'de' => 'Projekte', 'ckb' => 'پڕۆژەکان', 'bad' => 'پرۆژە'],
            'ui_nav_experience' => ['en' => 'Experience', 'ar' => 'الخبرات', 'de' => 'Erfahrung', 'ckb' => 'ئەزموون', 'bad' => 'ئەزموون'],
            'ui_nav_activities' => ['en' => 'Activities', 'ar' => 'النشاطات', 'de' => 'Aktivitäten', 'ckb' => 'چالاکییەکان', 'bad' => 'چالاکی'],
            'ui_nav_contact' => ['en' => 'Contact', 'ar' => 'تواصل', 'de' => 'Kontakt', 'ckb' => 'پەیوەندی', 'bad' => 'پەیوەندی'],
            'ui_hero_subtitle' => ['en' => 'Computer Science graduate based in Duhok & Erbil, Iraq, open to relocation. I design and support web applications, university digital systems, and intelligent technical solutions.', 'ar' => 'خريج علوم حاسوب مقيم في دهوك وأربيل، العراق، ومستعد للانتقال. أصمّم وأدعم تطبيقات الويب والأنظمة الرقمية الجامعية والحلول التقنية الذكية.', 'de' => 'Informatik-Absolvent aus Duhok & Erbil, Irak, umzugsbereit. Ich entwickle und betreue Webanwendungen, digitale Universitätssysteme und intelligente technische Lösungen.', 'ckb' => 'دەرچووی زانستی کۆمپیوتەر، نیشتەجێ لە دهۆک و هەولێر، عێراق، ئامادەم بۆ گواستنەوە. ئەپڵیکەیشنی وێب و سیستەمی دیجیتاڵی زانکۆ و چارەسەری تەکنیکی زیرەک دیزاین و پشتگیری دەکەم.', 'bad' => 'ئەز دەرچووی زانستێن کۆمپیوتەرێ مە ل دهۆک و هەولێرێ، عێراق، و ئامادەم بۆ گوهەستنێ. ئەز ئەپلیکەیشنێن وێبێ، سیستەمێن دیجیتاڵ یێن زانکۆیێ و چارەسەریێن تەکنیکی یێن زیرەک دیزاین دکەم و پشتگیریا وان دکەم.'],
            'ui_hero_cta_contact' => ['en' => 'Get in touch', 'ar' => 'تواصل معي', 'de' => 'Kontakt aufnehmen', 'ckb' => 'پەیوەندیم پێوە بکە', 'bad' => 'پەیوەندیێ بکە'],
            'ui_hero_cta_projects' => ['en' => 'View projects', 'ar' => 'عرض المشاريع', 'de' => 'Projekte ansehen', 'ckb' => 'بینینی پڕۆژەکان', 'bad' => 'پرۆژەیان ببینە'],
            'ui_about_kicker' => ['en' => 'About', 'ar' => 'نبذة', 'de' => 'Über mich', 'ckb' => 'دەربارە', 'bad' => 'دەربارەی من'],
            'ui_about_title' => ['en' => 'A bit about my background', 'ar' => 'لمحة عن خلفيتي', 'de' => 'Etwas zu meinem Hintergrund', 'ckb' => 'کورتەیەک دەربارەی پاشخانم', 'bad' => 'هندەک دەربارەی پاشخانەیا من'],
            'ui_services_kicker' => ['en' => 'What I do', 'ar' => 'ما أقدّمه', 'de' => 'Was ich tue', 'ckb' => 'ئەوەی دەیکەم', 'bad' => 'ئەو کارێن ئەز دکەم'],
            'ui_services_title' => ['en' => 'Services', 'ar' => 'الخدمات', 'de' => 'Leistungen', 'ckb' => 'خزمەتگوزارییەکان', 'bad' => 'خزمەت'],
            'ui_projects_kicker' => ['en' => 'Selected work', 'ar' => 'أعمال مختارة', 'de' => 'Ausgewählte Arbeiten', 'ckb' => 'کارە هەڵبژێردراوەکان', 'bad' => 'کارێن هەلبژارتی'],
            'ui_projects_title' => ['en' => 'Projects', 'ar' => 'المشاريع', 'de' => 'Projekte', 'ckb' => 'پڕۆژەکان', 'bad' => 'پرۆژە'],
            'ui_projects_view' => ['en' => 'View on GitHub', 'ar' => 'عرض على GitHub', 'de' => 'Auf GitHub ansehen', 'ckb' => 'بینین لە GitHub', 'bad' => 'ل GitHub ببینە'],
            'ui_experience_kicker' => ['en' => 'Career so far', 'ar' => 'مسيرتي', 'de' => 'Werdegang', 'ckb' => 'ڕێگەی کارم', 'bad' => 'رێکا من'],
            'ui_experience_title' => ['en' => 'Experience', 'ar' => 'الخبرات', 'de' => 'Erfahrung', 'ckb' => 'ئەزموون', 'bad' => 'ئەزموون'],
            'ui_activities_kicker' => ['en' => 'Latest', 'ar' => 'الأحدث', 'de' => 'Neuestes', 'ckb' => 'نوێترین', 'bad' => 'نووترین'],
            'ui_activities_title' => ['en' => 'Activities & Updates', 'ar' => 'النشاطات والتحديثات', 'de' => 'Aktivitäten & Updates', 'ckb' => 'چالاکی و نوێکارییەکان', 'bad' => 'چالاکی و نووکردنەوە'],
            'ui_activities_empty' => ['en' => 'No activities posted yet.', 'ar' => 'لا توجد نشاطات منشورة بعد.', 'de' => 'Noch keine Aktivitäten veröffentlicht.', 'ckb' => 'هێشتا هیچ چالاکییەک بڵاو نەکراوەتەوە.', 'bad' => 'هێشتا چالاکیەک نەهاتیە بەلاڤکرن.'],
            'ui_contact_title' => ['en' => 'Get in touch', 'ar' => 'تواصل معي', 'de' => 'Kontakt aufnehmen', 'ckb' => 'پەیوەندیم پێوە بکە', 'bad' => 'پەیوەندیێ بکە'],
            'ui_form_name' => ['en' => 'Your name', 'ar' => 'اسمك', 'de' => 'Ihr Name', 'ckb' => 'ناوت', 'bad' => 'ناڤێ تە'],
            'ui_form_email' => ['en' => 'Your email', 'ar' => 'بريدك الإلكتروني', 'de' => 'Ihre E-Mail', 'ckb' => 'ئیمەیڵەکەت', 'bad' => 'ئیمەیلا تە'],
            'ui_form_subject' => ['en' => 'Subject (optional)', 'ar' => 'الموضوع (اختياري)', 'de' => 'Betreff (optional)', 'ckb' => 'بابەت (ئیختیاری)', 'bad' => 'بابەت (ئارەزوومەندانە)'],
            'ui_form_message' => ['en' => 'Your message', 'ar' => 'رسالتك', 'de' => 'Ihre Nachricht', 'ckb' => 'نامەکەت', 'bad' => 'پەیاما تە'],
            'ui_form_send' => ['en' => 'Send message', 'ar' => 'إرسال الرسالة', 'de' => 'Nachricht senden', 'ckb' => 'ناردنی نامە', 'bad' => 'پەیامێ بفرێنە'],
            'ui_footer_rights' => ['en' => 'All rights reserved.', 'ar' => 'جميع الحقوق محفوظة.', 'de' => 'Alle Rechte vorbehalten.', 'ckb' => 'هەموو مافەکان پارێزراون.', 'bad' => 'هەمی ماف پاراستینە.'],
            'ui_projects_details' => ['en' => 'View details', 'ar' => 'عرض التفاصيل', 'de' => 'Details ansehen', 'ckb' => 'بینینی وردەکارییەکان', 'bad' => 'وردەکاریان ببینە'],
            'ui_hero_cta_cv' => ['en' => 'Download CV', 'ar' => 'تحميل السيرة الذاتية', 'de' => 'Lebenslauf herunterladen', 'ckb' => 'داگرتنی CV', 'bad' => 'CV دابگرە'],
            'ui_education_kicker' => ['en' => 'Academic background', 'ar' => 'الخلفية الأكاديمية', 'de' => 'Akademischer Hintergrund', 'ckb' => 'پاشخانی ئەکادیمی', 'bad' => 'پاشخانا ئەکادیمی'],
            'ui_education_title' => ['en' => 'Education', 'ar' => 'التعليم', 'de' => 'Ausbildung', 'ckb' => 'خوێندن', 'bad' => 'خواندن'],
            'ui_certifications_kicker' => ['en' => 'Credentials', 'ar' => 'الاعتمادات', 'de' => 'Nachweise', 'ckb' => 'بڕوانامەکان', 'bad' => 'بروانامە'],
            'ui_certifications_title' => ['en' => 'Certifications', 'ar' => 'الشهادات', 'de' => 'Zertifikate', 'ckb' => 'بڕوانامەکان', 'bad' => 'بروانامە'],
            'ui_certifications_view' => ['en' => 'View certificate', 'ar' => 'عرض الشهادة', 'de' => 'Zertifikat ansehen', 'ckb' => 'بینینی بڕوانامە', 'bad' => 'بروانامەیێ ببینە'],
            'ui_achievements_kicker' => ['en' => 'Highlights', 'ar' => 'أبرز النقاط', 'de' => 'Highlights', 'ckb' => 'گرنگترینەکان', 'bad' => 'گرنگترین'],
            'ui_achievements_title' => ['en' => 'Achievements', 'ar' => 'الإنجازات', 'de' => 'Erfolge', 'ckb' => 'دەستکەوتەکان', 'bad' => 'دەستکەفتن'],
            'ui_languages_kicker' => ['en' => 'Communication', 'ar' => 'التواصل', 'de' => 'Kommunikation', 'ckb' => 'پەیوەندی', 'bad' => 'پەیوەندی'],
            'ui_languages_title' => ['en' => 'Languages', 'ar' => 'اللغات', 'de' => 'Sprachen', 'ckb' => 'زمانەکان', 'bad' => 'زمان'],
            'ui_nav_education' => ['en' => 'Education', 'ar' => 'التعليم', 'de' => 'Ausbildung', 'ckb' => 'خوێندن', 'bad' => 'خواندن'],
            'ui_nav_certifications' => ['en' => 'Certifications', 'ar' => 'الشهادات', 'de' => 'Zertifikate', 'ckb' => 'بڕوانامەکان', 'bad' => 'بروانامە'],
            'ui_nav_achievements' => ['en' => 'Achievements', 'ar' => 'الإنجازات', 'de' => 'Erfolge', 'ckb' => 'دەستکەوتەکان', 'bad' => 'دەستکەفتن'],
            'ui_nav_languages' => ['en' => 'Languages', 'ar' => 'اللغات', 'de' => 'Sprachen', 'ckb' => 'زمانەکان', 'bad' => 'زمان'],
            'ui_hero_title' => ['en' => 'Hi, I\'m [Your Name] — I build digital systems that make work simpler.', 'ar' => 'مرحباً، أنا [اسمك] — أبني أنظمة رقمية تجعل العمل أبسط.', 'de' => 'Hallo, ich bin [Your Name] — ich entwickle digitale Systeme, die Arbeit einfacher machen.', 'ckb' => 'سڵاو، من [ناوت]م — سیستەمی دیجیتاڵ دروست دەکەم کە کار ئاسانتر دەکات.', 'bad' => 'سلاڤ، ئەز [ناڤێ تە]م — ئەز سیستەمێن دیجیتاڵ دروست دکەم کو کاران ئاسانتر دکەن.'],
            'ui_contact_kicker' => ['en' => 'Let\'s work together', 'ar' => 'لنعمل معاً', 'de' => 'Lassen Sie uns zusammenarbeiten', 'ckb' => 'با پێکەوە کار بکەین', 'bad' => 'وەرن ئەم پێکڤە کار بکەین'],
            'ui_contact_subtitle' => ['en' => 'Have a project, role, or idea in mind? Send a message and I\'ll reply as soon as I can.', 'ar' => 'لديك مشروع أو وظيفة أو فكرة؟ أرسل رسالة وسأردّ في أقرب وقت.', 'de' => 'Haben Sie ein Projekt, eine Stelle oder eine Idee? Schreiben Sie mir, ich antworte schnellstmöglich.', 'ckb' => 'پڕۆژە یان پۆست یان بیرۆکەیەکت هەیە؟ نامەیەک بنێرە و بە زووترین کات وەڵامت دەدەمەوە.', 'bad' => 'پرۆژەیەک، دەرفەتەکا کاری یان بیرۆکەیەک هەیە؟ پەیامەکێ بفرێنە و ئەز د دەمەکێ کورت دا بەرسڤا تە ددەم.'],
            'ui_dev_badge' => ['en' => '</developer>', 'ar' => '</developer>', 'de' => '</developer>', 'ckb' => '</developer>', 'bad' => '</developer>'],
            'ui_github' => ['en' => 'GitHub', 'ar' => 'GitHub', 'de' => 'GitHub', 'ckb' => 'GitHub', 'bad' => 'GitHub'],
        ];
        foreach ($uiLabels as $key => $vals) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => json_encode($vals, JSON_UNESCAPED_UNICODE), 'is_translatable' => true]
            );
        }

    }
}
    
