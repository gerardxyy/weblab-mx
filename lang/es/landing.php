<?php

return [

    'meta' => [
        'description' => 'WebLab MX — Agencia de desarrollo web profesional. Construimos experiencias digitales que generan resultados reales para tu negocio.',
        'title'       => 'WebLab MX — Desarrollo Web Profesional',
    ],

    'nav' => [
        'services'  => 'Servicios',
        'portfolio' => 'Portafolio',
        'contact'   => 'Contacto',
        'get_quote' => 'Cotizar',
    ],

    'footer' => [
        'tagline'          => 'Construimos experiencias digitales que generan resultados reales. Basados en México, atendiendo clientes en todo el mundo.',
        'services_heading' => 'Servicios',
        'contact_heading'  => 'Contacto',
        'get_quote'        => 'Cotizar',
        'rights'           => 'Todos los derechos reservados.',
    ],

    'hero' => [
        'badge'               => 'Agencia de Desarrollo Web — México',
        'h1_before_accent'    => 'Construimos',
        'h1_accent'           => 'Experiencias',
        'h1_after_accent'     => 'Digitales que',
        'h1_last_line'        => 'Generan Resultados',
        'description'         => 'Desde sitios web empresariales hasta aplicaciones web complejas y automatización — diseñamos, desarrollamos y lanzamos productos digitales que hacen crecer tu negocio.',
        'cta_primary'         => 'Ver Nuestro Trabajo',
        'cta_secondary'       => 'Cotización Gratis',
        'stat_projects_value' => '30+',
        'stat_projects_label' => 'Proyectos entregados',
        'stat_sat_value'      => '98%',
        'stat_sat_label'      => 'Satisfacción del cliente',
        'stat_years_value'    => '4 años',
        'stat_years_label'    => 'En la industria',
        'conversions_label'   => 'Conversiones',
    ],

    'services' => [
        'badge'        => 'Lo Que Hacemos',
        'heading'      => 'Servicios Diseñados para el Crecimiento',
        'description'  => 'Precios transparentes, entregables claros y un equipo que realmente se preocupa por tus resultados.',
        'most_popular' => 'Más Popular',
        'get_started'  => 'Comenzar',
        'lets_talk'    => 'Hablemos',
        'items'        => [
            [
                'slug'        => 'web-basic',
                'name'        => 'Web Básico',
                'description' => 'El punto de partida perfecto para pequeñas empresas y freelancers que necesitan una presencia en línea limpia, rápida y profesional.',
                'features'    => ['Hasta 5 páginas personalizadas', 'Diseño totalmente responsivo', 'Formulario de contacto', 'SEO básico', 'Soporte por 30 días'],
                'price'       => '$599',
                'featured'    => false,
            ],
            [
                'slug'        => 'web-pro',
                'name'        => 'Web Pro',
                'description' => 'Una aplicación web personalizada y completa construida para crecer — con CMS completo, capacidades de e-commerce y rendimiento avanzado.',
                'features'    => ['Páginas ilimitadas', 'CMS / Panel de administración personalizado', 'Listo para e-commerce', 'Integración de analíticas', 'Soporte por 90 días'],
                'price'       => '$1,499',
                'featured'    => true,
            ],
            [
                'slug'        => 'automation',
                'name'        => 'Automatización',
                'description' => 'Optimiza tus operaciones con flujos de trabajo personalizados, integraciones con APIs de terceros y automatización inteligente de procesos.',
                'features'    => ['Integraciones con APIs', 'Automatización de flujos', 'Dashboards personalizados', 'Pipelines de datos', 'Soporte continuo'],
                'price'       => 'Personalizado',
                'featured'    => false,
            ],
        ],
    ],

    'portfolio' => [
        'badge'         => 'Nuestro Trabajo',
        'heading'       => 'Resultados de los que Estamos Orgullosos',
        'description'   => 'Proyectos reales, clientes reales e impacto medible.',
        'tech_stack'    => 'Stack Tecnológico',
        'want_results'  => '¿Quieres resultados como estos?',
        'view_site'     => 'Ver Sitio',
        'start_project' => 'Iniciar un Proyecto',
        'items'         => [
            [
                'name'        => 'La Burger',
                'category'    => 'Sitio Web de Restaurante y Pedidos en Línea',
                'description' => 'Una presencia digital completa para una cadena local de hamburguesas — menú en línea, reservaciones de mesa, integración de entrega a domicilio y un panel de programa de lealtad.',
                'url'         => 'https://laburger.onrender.com/',
                'tech'        => ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL', 'Stripe'],
                'metrics'     => [
                    ['label' => 'Tasa de Conversión', 'value' => '+340%'],
                    ['label' => 'Pedidos en Línea',   'value' => '+280%'],
                    ['label' => 'Carga de Página',     'value' => '1.2s'],
                ],
            ],
        ],
    ],

    'contact' => [
        'badge'          => 'Contáctanos',
        'h2_line1'       => 'Construyamos Algo',
        'h2_accent'      => 'Juntos',
        'description'    => 'Cuéntanos sobre tu proyecto y te responderemos en menos de 24 horas con una propuesta personalizada.',
        'email_label'    => 'Correo',
        'response_label' => 'Tiempo de Respuesta',
        'response_value' => 'En menos de 24 horas',
        'location_label' => 'Ubicados En',
        'location_value' => 'México — Atendiendo Clientes en Todo el Mundo',
        'next_heading'   => '¿Qué sigue?',
        'step_1'         => 'Revisamos tu mensaje y preparamos una propuesta personalizada.',
        'step_2'         => 'Agendamos una llamada de descubrimiento gratuita para alinear los objetivos.',
        'step_3'         => 'Comenzamos a desarrollar — con actualizaciones semanales en el camino.',
        'form' => [
            'name_label'          => 'Nombre',
            'name_placeholder'    => 'Juan García',
            'email_label'         => 'Correo Electrónico',
            'email_placeholder'   => 'juan@empresa.com',
            'service_label'       => 'Servicio de Interés',
            'service_placeholder' => 'Selecciona un servicio…',
            'service_basic'       => 'Web Básico — $599',
            'service_pro'         => 'Web Pro — $1,499',
            'service_automation'  => 'Automatización — Cotización personalizada',
            'service_other'       => 'Otro / No estoy seguro aún',
            'message_label'       => 'Mensaje',
            'message_placeholder' => 'Cuéntanos sobre tu proyecto — qué necesitas, tu cronograma, cualquier requerimiento específico…',
            'submit'              => 'Enviar Mensaje',
            'no_spam'             => 'Sin spam. Solo usaremos tu información para responder a esta consulta.',
        ],
    ],

];
