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
        'description' => 'Montaje completo de campañas, scripting y monitoreo para call centers con indicadores reales de rendimiento.',
        'href' => '#contacto',
        'cta' => 'Solicitar presupuesto',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h8M8 17h4"/></svg>',
      ],
      [
        'title' => 'Soluciones Issabel y Asterisk',
        'description' => 'Instalación, migración y optimización de PBX empresariales para atención, IVR y enrutamiento inteligente.',
        'href' => '#contacto',
        'cta' => 'Solicitar auditoría',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 12h20"/></svg>',
      ],
      [
        'title' => 'Automatización con n8n',
        'description' => 'Integración entre VoIP, CRM y procesos internos para reducir tareas manuales y acelerar la respuesta a clientes.',
        'href' => '#contacto',
        'cta' => 'Solicitar automatización',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h8M8 12h8M8 18h8"/><path d="M4 6h.01M4 12h.01M4 18h.01M20 6h.01M20 12h.01M20 18h.01"/></svg>',
      ],
      [
        'title' => 'Integración de IA',
        'description' => 'Análisis inteligente y respuestas automáticas que optimizan atención, métricas y ventas en tus procesos de voz.',
        'href' => '#contacto',
        'cta' => 'Solicitar solución',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 5 5 .7-3.8 3.7.9 5L12 15l-4.1 2.3.9-5L4 7.7 9 7l3-5z"/></svg>',
      ],
      [
        'title' => 'Desarrollo Laravel',
        'description' => 'Aplicaciones empresariales seguras y escalables con paneles administrativos y APIs integradas a tus operaciones VoIP.',
        'href' => '#contacto',
        'cta' => 'Solicitar desarrollo',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
      ],
      [
        'title' => 'Consultoría Tecnológica',
        'description' => 'Auditoría técnica, hoja de ruta y recomendaciones para convertir tu infraestructura VoIP y software en una ventaja competitiva.',
        'href' => '#contacto',
        'cta' => 'Solicitar consultoría',
        'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 6v4l3 2"/></svg>',
      ],
    ];

    $benefits = [
      'Generamos propuestas técnicas y comerciales alineadas a tus objetivos de negocio.',
      'Soporte especializado para minimizar tiempos de inactividad y mantener tu PBX activo.',
      'Reducción de costos operativos con arquitecturas VoIP bien diseñadas y seguras.',
      'Automatización con n8n para liberar equipos comerciales y mejorar la experiencia del cliente.',
      'Soluciones Laravel listas para escalar con tus próximos proyectos y nuevos canales de venta.',
      'Entrega de resultados medibles: más leads, menos abandonos y procesos más rápidos.',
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
        'description' => 'Despliegue en producción, configuración de campañas y análisis de resultados.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso Issabel/Asterisk',
        'description' => 'Configuración de PBX, IVR, enrutamiento y buenas prácticas para telefonía empresarial.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso n8n',
        'description' => 'Automatizaciones prácticas para conectar VoIP, CRM y procesos internos con bajo mantenimiento.',
        'href' => '#cursos',
      ],
      [
        'title' => 'Curso Laravel',
        'description' => 'Construcción de aplicaciones empresariales seguras, escalables y listas para integrar APIs.',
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

    $faqs = [
      [
        'question' => '¿Qué incluye una implementación de VICIdial para call center?',
        'answer' => 'Incluye el levantamiento de requisitos, instalación, configuración de campañas y agentes, enrutamiento, reportes, pruebas y acompañamiento para la puesta en producción.',
      ],
      [
        'question' => '¿Pueden integrar Asterisk, Issabel o VICIdial con nuestro CRM?',
        'answer' => 'Sí. Diseñamos integraciones mediante APIs, webhooks y aplicaciones Laravel para sincronizar contactos, llamadas, resultados de gestión y tareas de seguimiento.',
      ],
      [
        'question' => '¿Ofrecen soporte y optimización para una PBX VoIP existente?',
        'answer' => 'Sí. Auditamos la configuración, seguridad, calidad de audio, rutas, IVR y capacidad del servidor, y proponemos mejoras priorizadas según el impacto operativo.',
      ],
      [
        'question' => '¿Qué procesos de un call center se pueden automatizar con n8n?',
        'answer' => 'Se pueden automatizar la asignación y actualización de leads, notificaciones, seguimiento comercial, sincronización con CRM, generación de reportes y otros flujos repetitivos.',
      ],
      [
        'question' => '¿Cómo comienza un proyecto con VOIPCOM.NET?',
        'answer' => 'Comienza con una conversación sobre objetivos, infraestructura y volumen de operación. Con esa información preparamos el alcance técnico, las etapas y una propuesta comercial.',
      ],
    ];

    return view('home', compact('services', 'benefits', 'caseStudies', 'courses', 'testimonials', 'youtubeVideos', 'faqs'));
  }
}
