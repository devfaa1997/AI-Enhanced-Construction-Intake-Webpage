<?php
define('SITE_NAME', 'BuildVision AI');
define('SITE_URL', 'https://buildvision.ai');
define('COMPANY_NAME', 'BuildVision AI');
define('COMPANY_ADDRESS', '123 Construction Way, Suite 100, Building City, BC 12345');
define('COMPANY_PHONE', '(555) 123-4567');
define('COMPANY_EMAIL', 'info@buildvision.ai');
define('COMPANY_HOURS', 'Mon-Fri: 8am - 6pm, Sat: 9am - 2pm');

$social_links = [
    'facebook' => '#',
    'twitter' => '#',
    'instagram' => '#',
    'linkedin' => '#'
];

$services = [
    ['icon' => 'fa-home', 'title' => 'Custom Homes', 'desc' => 'Build your perfect home from the ground up with AI-assisted design and planning'],
    ['icon' => 'fa-paint-roller', 'title' => 'Renovations', 'desc' => 'Transform existing spaces with smart renovation solutions and virtual previews'],
    ['icon' => 'fa-building', 'title' => 'Commercial', 'desc' => 'Professional commercial construction with AI-powered project management'],
    ['icon' => 'fa-cube', 'title' => 'AI Rendering', 'desc' => 'Generate photorealistic building renderings in minutes with our AI engine']
];

$projects = [
    ['title' => 'Modern Lake House', 'desc' => 'Custom lakefront property with panoramic views', 'status' => 'planning', 'progress' => 15, 'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&q=80'],
    ['title' => 'Urban Loft Renovation', 'desc' => 'Complete renovation of historic downtown loft', 'status' => 'in-progress', 'progress' => 65, 'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800&q=80'],
    ['title' => 'Family Estate Home', 'desc' => 'Spacious family home with smart home features', 'status' => 'completed', 'progress' => 100, 'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80'],
    ['title' => 'Commercial Office Complex', 'desc' => 'Modern office space with sustainable design', 'status' => 'planning', 'progress' => 10, 'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80'],
    ['title' => 'Backyard ADU', 'desc' => 'Accessory dwelling unit for guests', 'status' => 'in-progress', 'progress' => 40, 'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=800&q=80'],
    ['title' => 'Pool House Pavilion', 'desc' => 'Outdoor entertainment space', 'status' => 'completed', 'progress' => 100, 'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=800&q=80']
];

$testimonials = [
    ['name' => 'Michael Johnson', 'text' => 'The AI rendering feature was incredible! We could see exactly what our dream home would look like before we even broke ground. The team brought our vision to life perfectly.', 'project' => 'Modern Lake House - Completed', 'initials' => 'MJ'],
    ['name' => 'Sarah Rodriguez', 'text' => 'The cost estimator gave us such accurate projections that we stayed within budget throughout the entire build. The AI chat feature answered all our questions instantly.', 'project' => 'Family Estate Home - Completed', 'initials' => 'SR'],
    ['name' => 'Thomas Chen', 'text' => "Building our custom home was stress-free thanks to the AI-powered project management. We always knew what was happening and could communicate directly through the portal.", 'project' => 'Urban Loft Renovation - In Progress', 'initials' => 'TC']
];
