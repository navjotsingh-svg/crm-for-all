<?php

/**
 * Industry-neutral CRM terminology and defaults.
 * Override labels via env or publish this config per deployment.
 */
return [

    'labels' => [
        'workspace' => 'workspace',
        'company' => 'company',
        'property_type' => 'Category',
        'project' => 'Product',
        'project_plural' => 'Products',
        'catalog_links' => 'Catalog links',
        'site_visit' => 'Meeting',
        'site_visits' => 'Meetings',
        'booking' => 'Closed won',
        'capture_heading' => 'Get in touch',
        'capture_subheading' => 'Our team will respond shortly.',
        'email_inquiry_subject' => 'Regarding your inquiry',
        'ai_matching' => 'Product matching',
    ],

  /** Lead category options (stored in leads.property_type column). */
    'lead_categories' => [
        'General',
        'Product A',
        'Product B',
        'Service',
        'Enterprise',
        'SMB',
        'Retail',
        'Wholesale',
        'Other',
    ],

];
