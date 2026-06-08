<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
  public function __invoke(): View
  {
    $services = [
      [
        'title' => 'Implementación de VICIdial',
        'description' => 'Instalación y configuración de campañas, agentes y reportes para centros de contacto de alto rendimiento.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h8M8 17h4"/></svg>',
      ],
      [
        'title' => 'Soluciones Asterisk',
        'description' => 'Despliegues robustos de PBX, IVR y enrutamiento inteligente para operaciones confiables y escalables.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 12h20"/></svg>',
      ],
      [
        'title' => 'Automatización con n8n',
        'description' => 'Flujos automatizados que integran VoIP, CRM y procesos internos para reducir tareas manuales.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h8M8 12h8M8 18h8"/><path d="M4 6h.01M4 12h.01M4 18h.01M20 6h.01M20 12h.01M20 18h.01"/></svg>',
      ],
      [
        'title' => 'Integración de IA',
        'description' => 'Sistemas inteligentes que analizan datos, generan respuestas y optimizan la experiencia de cliente.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 5 5 .7-3.8 3.7.9 5L12 15l-4.1 2.3.9-5L4 7.7 9 7l3-5z"/></svg>',
      ],
      [
        'title' => 'Desarrollo Laravel',
        'description' => 'Aplicaciones personalizadas con arquitectura modular, APIs y paneles administrativos listos para crecer.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
      ],
      [
        'title' => 'Consultoría Tecnológica',
        'description' => 'Estrategia, auditoría y hoja de ruta técnica enfocada en VoIP, Call Centers y automatización empresarial.',
        'href' => '#servicios',
        'cta' => 'Más información',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 6v4l3 2"/></svg>',
      ],
    ];

    $benefits = [
      'Experiencia práctica en implementación y operación real de centros de llamadas.',
      'Soluciones modulares diseñadas para escalar con su negocio y su tecnología.',
      'Despliegues ágiles que aceleran el retorno de inversión desde la primera semana.',
      'Soporte especializado 24/7 para infraestructura VoIP y procesos críticos.',
      'Automatización de tareas repetitivas y sincronización de sistemas vía n8n.',
      'Optimización de costos con arquitectura técnica robusta y definición de métricas.',
    ];

    $caseStudies = [
      [
        'title' => 'Call Center de 50 agentes',
        'technology' => 'VICIdial + Asterisk',
        'result' => 'Tiempos de atención 30% más rápidos y 18% menos abandonos.',
      ],
      [
        'title' => 'Integración CRM + VICIdial',
        'technology' => 'API + Laravel',
        'result' => 'Gestión de leads en tiempo real y seguimiento automático de oportunidades.',
      ],
      [
        'title' => 'Automatización con n8n',
        'technology' => 'n8n + Webhooks',
        'result' => 'Eliminación de tareas manuales en 7 procesos clave del negocio.',
      ],
      [
        'title' => 'Desarrollo Laravel personalizado',
        'technology' => 'Panel administrativo + OAuth',
        'result' => 'Plataforma de control centralizada para operaciones y analítica interna.',
      ],
    ];

    $courses = [
      [
        'title' => 'Curso VICIdial',
        'description' => 'Capacitación práctica en campañas, agents y métricas de desempeño.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso Asterisk',
        'description' => 'Configuración de PBX, IVR y enrutamiento para ambientes empresariales.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso n8n',
        'description' => 'Automatización de procesos con flujos visuales y conexiones entre sistemas.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso Laravel',
        'description' => 'Desarrollo de aplicaciones seguras, escalables y orientadas a negocios.',
        'href' => '#cursos',
      ],
    ];

    $testimonials = [
      [
        'name' => 'Ana López',
        'company' => 'Centro de Contacto Nova',
        'role' => 'Directora de Operaciones',
        'comment' => 'VOIPCOM nos entregó una solución estable para 50 agentes y soporte técnico con atención real.',
      ],
      [
        'name' => 'Jorge Ramírez',
        'company' => 'LogiTech CRM',
        'role' => 'Gerente de TI',
        'comment' => 'La integración de VICIdial con nuestro CRM cambió la forma en la que hacemos seguimiento de leads.',
      ],
      [
        'name' => 'María Pérez',
        'company' => 'Fintech Pro',
        'role' => 'Chief Product Officer',
        'comment' => 'Automatizar con n8n aceleró procesos internos y redujo errores de sincronización en un 90%.',
      ],
    ];

    $youtubeVideos = [
      [
        'title' => 'Cómo implementar VICIdial paso a paso',
        'description' => 'Guía técnica ligera para desplegar campañas con métricas en vivo.',
        'href' => 'https://www.youtube.com/watch?v=L5zrg49nCb0',
      ],
      [
        'title' => 'Automatizando procesos con n8n',
        'description' => 'Integración práctica entre automatización y aplicaciones empresariales.',
        'href' => 'https://youtu.be/2U8yoGORD38',
      ],
    ];

    return view('home', compact('services', 'benefits', 'caseStudies', 'courses', 'testimonials', 'youtubeVideos'));
  }
}
