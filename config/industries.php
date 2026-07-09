<?php

/**
 * Industry profiles — modules, labels, and pipeline defaults per vertical.
 */
return [

    'default' => 'general',

    'profiles' => [

        'general' => [
            'name' => 'General Sales',
            'tagline' => 'B2B, B2C & service businesses',
            'icon' => 'fas fa-briefcase',
            'color' => '#2563eb',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'lead_distribution', 'reception',
            ],
            'labels' => [
                'property_type' => 'Category',
                'project' => 'Product',
                'project_plural' => 'Products',
                'catalog_links' => 'Catalog links',
                'site_visit' => 'Meeting',
                'site_visits' => 'Meetings',
                'booking' => 'Closed won',
                'capture_heading' => 'Get in touch',
                'email_inquiry_subject' => 'Regarding your inquiry',
                'ai_matching' => 'Product matching',
            ],
            'lead_categories' => [
                'General', 'Product', 'Service', 'Enterprise', 'SMB', 'Retail', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Qualified',
                'Meeting', 'Negotiation', 'Closed Won', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Discovery', 'Qualification', 'Proposal', 'Meeting', 'Negotiation', 'Closed won', 'Closed lost',
            ],
        ],

        'real_estate' => [
            'name' => 'Real Estate',
            'tagline' => 'Agencies, builders & property sales',
            'icon' => 'fas fa-building',
            'color' => '#1e3a5f',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'lead_distribution', 'products', 'catalog_links', 'reception', 'ai_matching',
            ],
            'labels' => [
                'property_type' => 'Property type',
                'project' => 'Project',
                'project_plural' => 'Projects',
                'catalog_links' => 'Property links',
                'site_visit' => 'Site visit',
                'site_visits' => 'Site visits',
                'booking' => 'Booking',
                'capture_heading' => 'Get property details',
                'email_inquiry_subject' => 'Regarding your property inquiry',
                'ai_matching' => 'Property matching',
            ],
            'lead_categories' => [
                'Residential', 'Commercial', 'Plot / Land', 'Villa', 'Apartment',
                'Office', 'Retail', 'Warehouse', 'Mixed use',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Ready to Invest',
                'Site Visit', 'Negotiation', 'Booked', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Requirement', 'Qualification', 'Options shared', 'Site visit',
                'Negotiation', 'Booking', 'Closed won', 'Closed lost',
            ],
        ],

        'healthcare' => [
            'name' => 'Healthcare',
            'tagline' => 'Clinics, hospitals & patient enquiries',
            'icon' => 'fas fa-heartbeat',
            'color' => '#dc2626',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'staff', 'reception',
            ],
            'labels' => [
                'property_type' => 'Department',
                'project' => 'Treatment',
                'project_plural' => 'Treatments',
                'catalog_links' => 'Service links',
                'site_visit' => 'Appointment',
                'site_visits' => 'Appointments',
                'booking' => 'Booked',
                'capture_heading' => 'Book an appointment',
                'email_inquiry_subject' => 'Regarding your health enquiry',
                'ai_matching' => 'Treatment matching',
            ],
            'lead_categories' => [
                'General', 'Cardiology', 'Orthopedics', 'Dental', 'Pediatrics',
                'Dermatology', 'Diagnostics', 'Surgery', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Qualified',
                'Appointment', 'Negotiation', 'Booked', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Enquiry', 'Triage', 'Consultation', 'Appointment', 'Follow-up', 'Admitted', 'Closed',
            ],
        ],

        'automotive' => [
            'name' => 'Automotive',
            'tagline' => 'Dealers, showrooms & vehicle sales',
            'icon' => 'fas fa-car',
            'color' => '#0d9488',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'lead_distribution', 'products', 'catalog_links', 'reception', 'ai_matching',
            ],
            'labels' => [
                'property_type' => 'Vehicle type',
                'project' => 'Model',
                'project_plural' => 'Models',
                'catalog_links' => 'Vehicle links',
                'site_visit' => 'Test drive',
                'site_visits' => 'Test drives',
                'booking' => 'Booked',
                'capture_heading' => 'Enquire about a vehicle',
                'email_inquiry_subject' => 'Regarding your vehicle enquiry',
                'ai_matching' => 'Vehicle matching',
            ],
            'lead_categories' => [
                'Sedan', 'SUV', 'Hatchback', 'Electric', 'Commercial', 'Two-wheeler', 'Used', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Test Drive',
                'Negotiation', 'Booked', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Enquiry', 'Qualification', 'Quote', 'Test drive', 'Negotiation', 'Booked', 'Delivered', 'Lost',
            ],
        ],

        'retail' => [
            'name' => 'Retail & E-commerce',
            'tagline' => 'Stores, brands & online sellers',
            'icon' => 'fas fa-shopping-bag',
            'color' => '#7c3aed',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'products', 'catalog_links',
            ],
            'labels' => [
                'property_type' => 'Category',
                'project' => 'Product line',
                'project_plural' => 'Product lines',
                'catalog_links' => 'Catalog links',
                'site_visit' => 'Store visit',
                'site_visits' => 'Store visits',
                'booking' => 'Order placed',
                'capture_heading' => 'Product enquiry',
                'email_inquiry_subject' => 'Regarding your order enquiry',
                'ai_matching' => 'Product matching',
            ],
            'lead_categories' => [
                'Electronics', 'Fashion', 'Home', 'Beauty', 'Grocery', 'Furniture', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Browsing', 'Interested', 'Cart',
                'Negotiation', 'Ordered', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Enquiry', 'Qualification', 'Quote', 'Store visit', 'Negotiation', 'Ordered', 'Closed won', 'Closed lost',
            ],
        ],

        'education' => [
            'name' => 'Education',
            'tagline' => 'Schools, coaching & training institutes',
            'icon' => 'fas fa-graduation-cap',
            'color' => '#ea580c',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'staff', 'products', 'reception',
            ],
            'labels' => [
                'property_type' => 'Program',
                'project' => 'Course',
                'project_plural' => 'Courses',
                'catalog_links' => 'Course links',
                'site_visit' => 'Campus visit',
                'site_visits' => 'Campus visits',
                'booking' => 'Enrolled',
                'capture_heading' => 'Course enquiry',
                'email_inquiry_subject' => 'Regarding your admission enquiry',
                'ai_matching' => 'Course matching',
            ],
            'lead_categories' => [
                'Undergraduate', 'Postgraduate', 'Certification', 'Coaching', 'Online', 'Corporate training', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Counseling',
                'Campus Visit', 'Negotiation', 'Enrolled', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Enquiry', 'Counseling', 'Application', 'Campus visit', 'Interview', 'Enrolled', 'Closed won', 'Closed lost',
            ],
        ],

        'immigration' => [
            'name' => 'Immigration',
            'tagline' => 'Visa consultants & migration agencies',
            'icon' => 'fas fa-passport',
            'color' => '#0369a1',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'lead_distribution', 'products', 'catalog_links', 'reception',
            ],
            'labels' => [
                'property_type' => 'Visa type',
                'project' => 'Program',
                'project_plural' => 'Programs',
                'catalog_links' => 'Program links',
                'site_visit' => 'Consultation',
                'site_visits' => 'Consultations',
                'booking' => 'Application filed',
                'capture_heading' => 'Immigration enquiry',
                'email_inquiry_subject' => 'Regarding your immigration enquiry',
                'ai_matching' => 'Program matching',
            ],
            'lead_categories' => [
                'Work visa', 'Student visa', 'Permanent residency', 'Family sponsorship',
                'Visitor visa', 'Business immigration', 'Citizenship', 'Appeal / Refusal', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Eligibility check',
                'Consultation', 'Documents pending', 'Application filed', 'Under review',
                'Approved', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Enquiry', 'Eligibility', 'Consultation', 'Documentation',
                'Application submitted', 'Processing', 'Decision', 'Closed',
            ],
        ],

        'services' => [
            'name' => 'Professional Services',
            'tagline' => 'Consulting, agencies & freelancers',
            'icon' => 'fas fa-handshake',
            'color' => '#475569',
            'modules' => [
                'leads', 'tasks', 'follow_ups', 'reports', 'integrations', 'capture_forms',
                'data', 'staff', 'lead_distribution',
            ],
            'labels' => [
                'property_type' => 'Service type',
                'project' => 'Engagement',
                'project_plural' => 'Engagements',
                'catalog_links' => 'Service links',
                'site_visit' => 'Client meeting',
                'site_visits' => 'Client meetings',
                'booking' => 'Won',
                'capture_heading' => 'Request a consultation',
                'email_inquiry_subject' => 'Regarding your service enquiry',
                'ai_matching' => 'Service matching',
            ],
            'lead_categories' => [
                'Consulting', 'Design', 'Marketing', 'Legal', 'Accounting', 'IT', 'Other',
            ],
            'lead_statuses' => [
                'New', 'Not connected', 'Cold', 'Exploring', 'Interested', 'Proposal Sent',
                'Meeting', 'Negotiation', 'Won', 'On Hold', 'Dead',
            ],
            'lead_stages' => [
                'Discovery', 'Qualification', 'Proposal', 'Meeting', 'Negotiation', 'Won', 'Lost',
            ],
        ],

    ],

];
