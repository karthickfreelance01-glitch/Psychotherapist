<?php

return [
    'name' => 'Psychotherapist',
    'tagline' => 'Guided therapy exercises, doctor support and progress tracking in one calm space.',
    'doctor' => 'Dr. Ananya Rao, M.Phil Clinical Psychology',
    'email' => 'care@psychotherapist.in',
    'phone' => '+91 98765 43210',
    'address' => '2nd Floor, Wellness Avenue, Anna Nagar, Chennai, Tamil Nadu 600040',
    'hours' => 'Mon – Sat, 9:00 AM – 7:00 PM IST',

    'social' => [
        ['icon' => 'fa-facebook-f', 'label' => 'Facebook', 'url' => '#'],
        ['icon' => 'fa-instagram', 'label' => 'Instagram', 'url' => '#'],
        ['icon' => 'fa-x-twitter', 'label' => 'X', 'url' => '#'],
        ['icon' => 'fa-linkedin-in', 'label' => 'LinkedIn', 'url' => '#'],
        ['icon' => 'fa-youtube', 'label' => 'YouTube', 'url' => '#'],
    ],

    'plan' => [
        'name' => 'Psychotherapist – 30 Days',
        'price' => 499,
        'validity' => 30,
        'features' => [
            '30-day subscription access',
            'Access to demo and subscription content',
            'Doctor support',
            'Customer dashboard access',
            'Progress tracking',
            'Subscription management',
        ],
    ],

    'features' => [
        ['icon' => 'fa-circle-play', 'title' => 'Guided Exercise Videos', 'text' => 'Step-by-step therapist-led videos for eye relaxation, breathing and mindful focus you can follow at home.', 'tone' => 'blue'],
        ['icon' => 'fa-gauge-high', 'title' => 'Personal Wellness Dashboard', 'text' => 'See your plan, validity, sessions and support requests together in one clean, private dashboard.', 'tone' => 'violet'],
        ['icon' => 'fa-user-doctor', 'title' => 'Doctor Support', 'text' => 'Raise a support request any time and get a written response from our clinical team inside your account.', 'tone' => 'teal'],
        ['icon' => 'fa-crown', 'title' => 'Subscription-Based Access', 'text' => 'One simple ₹499 plan unlocks 30 days of premium content. No hidden charges, renew whenever you like.', 'tone' => 'amber'],
        ['icon' => 'fa-chart-line', 'title' => 'Progress Tracking', 'text' => 'Track watched sessions and days remaining so you can build a steady, healthy routine.', 'tone' => 'rose'],
        ['icon' => 'fa-shield-halved', 'title' => 'Secure Account Management', 'text' => 'Encrypted login, password reset and Razorpay-secured payments keep your data and money safe.', 'tone' => 'indigo'],
    ],

    'steps' => [
        ['icon' => 'fa-user-plus', 'title' => 'Create your account', 'text' => 'Register with your name, email and mobile number in under a minute.'],
        ['icon' => 'fa-crown', 'title' => 'Choose the 30-day plan', 'text' => 'Pick the ₹499 Psychotherapist plan and click Subscribe Now.'],
        ['icon' => 'fa-lock', 'title' => 'Pay securely with Razorpay', 'text' => 'UPI, cards, net banking or wallets. Payment is verified on our server.'],
        ['icon' => 'fa-spa', 'title' => 'Start your sessions', 'text' => 'Your subscription activates instantly. Watch videos and reach your doctor.'],
    ],

    'faqs' => [
        ['q' => 'What do I get with the ₹499 plan?', 'a' => '30 days of access to all subscription videos, your personal dashboard, progress tracking and written doctor support.'],
        ['q' => 'Can I watch the demo before paying?', 'a' => 'Yes. The Eye Exercises Demo is free to watch on the home page and inside your dashboard without a subscription.'],
        ['q' => 'What happens when my 30 days end?', 'a' => 'Paid content locks automatically. Your account, history and receipts stay safe, and you can renew in one click.'],
        ['q' => 'Is my payment secure?', 'a' => 'Payments are processed by Razorpay and every transaction is verified on our server before your plan is activated.'],
        ['q' => 'Is this a replacement for emergency care?', 'a' => 'No. If you are in crisis, please contact your local emergency number or a crisis helpline immediately.'],
    ],
];
