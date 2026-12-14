<?php

namespace App\Support;

class DemoData
{
    public static function user(): array
    {
        return [
            'name' => 'Priya Sharma',
            'first' => 'Priya',
            'email' => 'priya.sharma@example.com',
            'mobile' => '+91 98400 12345',
            'initials' => 'PS',
            'joined' => '02 Nov 2026',
        ];
    }

    public static function subscription(): array
    {
        return [
            'plan' => 'Psychotherapist – 30 Days',
            'status' => 'Active',
            'amount' => 499,
            'start' => '01 Dec 2026',
            'expiry' => '31 Dec 2026',
            'days_total' => 30,
            'days_left' => 17,
            'payment_status' => 'Paid',
            'support' => 'Available',
        ];
    }

    public static function videos(): array
    {
        return [
            ['slug' => 'eye-exercises-demo', 'title' => 'Eye Exercises Demo', 'category' => 'Eye Care', 'duration' => '0:12', 'access' => 'Free', 'views' => 1284, 'status' => 'Published', 'tone' => 'blue', 'icon' => 'fa-eye', 'src' => 'videos/eye-exercises-demo.mp4', 'poster' => 'images/videos/eye-exercises-demo.jpg', 'text' => 'A short guided routine to relax tired eyes: focus shifting, slow eye rolls and palming to reduce screen strain.'],
            ['slug' => 'box-breathing', 'title' => 'Box Breathing for Calm', 'category' => 'Breathing', 'duration' => '0:12', 'access' => 'Premium', 'views' => 842, 'status' => 'Published', 'tone' => 'teal', 'icon' => 'fa-wind', 'src' => 'videos/box-breathing.mp4', 'poster' => 'images/videos/box-breathing.jpg', 'text' => 'A four-count breathing pattern used by clinicians to settle the nervous system before stressful moments.'],
            ['slug' => 'grounding-5-4-3-2-1', 'title' => '5-4-3-2-1 Grounding', 'category' => 'Anxiety', 'duration' => '0:12', 'access' => 'Premium', 'views' => 731, 'status' => 'Published', 'tone' => 'violet', 'icon' => 'fa-hand-holding-heart', 'src' => 'videos/grounding-5-4-3-2-1.mp4', 'poster' => 'images/videos/grounding-5-4-3-2-1.jpg', 'text' => 'Bring yourself back to the present using your five senses. Helpful during racing thoughts or panic.'],
            ['slug' => 'progressive-muscle-relaxation', 'title' => 'Progressive Muscle Relaxation', 'category' => 'Relaxation', 'duration' => '0:12', 'access' => 'Premium', 'views' => 604, 'status' => 'Published', 'tone' => 'indigo', 'icon' => 'fa-person-rays', 'src' => 'videos/progressive-muscle-relaxation.mp4', 'poster' => 'images/videos/progressive-muscle-relaxation.jpg', 'text' => 'Tense and release each muscle group to let go of physical stress stored in the body.'],
            ['slug' => 'sleep-wind-down', 'title' => 'Sleep Wind-Down Routine', 'category' => 'Sleep', 'duration' => '0:12', 'access' => 'Premium', 'views' => 559, 'status' => 'Published', 'tone' => 'amber', 'icon' => 'fa-moon', 'src' => 'videos/sleep-wind-down.mp4', 'poster' => 'images/videos/sleep-wind-down.jpg', 'text' => 'A gentle evening routine combining breath, body scan and visualisation to prepare for restful sleep.'],
            ['slug' => 'mindful-focus', 'title' => 'Mindful Focus Training', 'category' => 'Focus', 'duration' => '0:12', 'access' => 'Premium', 'views' => 412, 'status' => 'Draft', 'tone' => 'rose', 'icon' => 'fa-brain', 'src' => 'videos/mindful-focus.mp4', 'poster' => 'images/videos/mindful-focus.jpg', 'text' => 'Short attention-training exercises to improve concentration for work and study.'],
        ];
    }

    public static function payments(): array
    {
        return [
            ['id' => 'PAY-1048', 'customer' => 'Priya Sharma', 'email' => 'priya.sharma@example.com', 'order' => 'order_PdX81Lm2Qa9ZkT', 'payment' => 'pay_PdX8Y4vWn3RkLm', 'amount' => 499, 'method' => 'UPI', 'date' => '01 Dec 2026, 10:42 AM', 'status' => 'Success'],
            ['id' => 'PAY-1047', 'customer' => 'Arjun Mehta', 'email' => 'arjun.mehta@example.com', 'order' => 'order_PdW55Kc1Pz7YhR', 'payment' => 'pay_PdW5f9qTn2JhAs', 'amount' => 499, 'method' => 'Card', 'date' => '30 Nov 2026, 06:15 PM', 'status' => 'Success'],
            ['id' => 'PAY-1046', 'customer' => 'Kavya Nair', 'email' => 'kavya.nair@example.com', 'order' => 'order_PdV29Hx0Mn5WqE', 'payment' => 'pay_PdV2k7sRb1GfDz', 'amount' => 499, 'method' => 'Net Banking', 'date' => '30 Nov 2026, 11:02 AM', 'status' => 'Failed'],
            ['id' => 'PAY-1045', 'customer' => 'Rahul Verma', 'email' => 'rahul.verma@example.com', 'order' => 'order_PdU18Gw9Lk4VpC', 'payment' => '—', 'amount' => 499, 'method' => 'UPI', 'date' => '29 Nov 2026, 09:47 PM', 'status' => 'Pending'],
            ['id' => 'PAY-1044', 'customer' => 'Sneha Iyer', 'email' => 'sneha.iyer@example.com', 'order' => 'order_PdT07Fv8Kj3UoB', 'payment' => 'pay_PdT0h5pQa9EdXy', 'amount' => 499, 'method' => 'Wallet', 'date' => '29 Nov 2026, 02:30 PM', 'status' => 'Success'],
            ['id' => 'PAY-1043', 'customer' => 'Vikram Singh', 'email' => 'vikram.singh@example.com', 'order' => 'order_PdS96Eu7Ji2TnA', 'payment' => '—', 'amount' => 499, 'method' => 'Card', 'date' => '28 Nov 2026, 07:19 PM', 'status' => 'Cancelled'],
            ['id' => 'PAY-1042', 'customer' => 'Priya Sharma', 'email' => 'priya.sharma@example.com', 'order' => 'order_PcR85Dt6Hh1SmZ', 'payment' => 'pay_PcR8g3nOz8CbWx', 'amount' => 499, 'method' => 'UPI', 'date' => '01 Nov 2026, 09:12 AM', 'status' => 'Success'],
            ['id' => 'PAY-1041', 'customer' => 'Meera Krishnan', 'email' => 'meera.k@example.com', 'order' => 'order_PcQ74Cs5Gg0RlY', 'payment' => 'pay_PcQ7f2mNy7BaVw', 'amount' => 499, 'method' => 'Card', 'date' => '28 Oct 2026, 04:55 PM', 'status' => 'Success'],
        ];
    }

    public static function customers(): array
    {
        return [
            ['id' => 1, 'name' => 'Priya Sharma', 'email' => 'priya.sharma@example.com', 'mobile' => '+91 98400 12345', 'joined' => '02 Nov 2026', 'plan' => 'Active', 'expiry' => '31 Dec 2026', 'spent' => 998, 'status' => 'Active', 'initials' => 'PS', 'tone' => 'blue'],
            ['id' => 2, 'name' => 'Arjun Mehta', 'email' => 'arjun.mehta@example.com', 'mobile' => '+91 99620 55821', 'joined' => '29 Nov 2026', 'plan' => 'Active', 'expiry' => '30 Dec 2026', 'spent' => 499, 'status' => 'Active', 'initials' => 'AM', 'tone' => 'violet'],
            ['id' => 3, 'name' => 'Kavya Nair', 'email' => 'kavya.nair@example.com', 'mobile' => '+91 90031 77410', 'joined' => '30 Nov 2026', 'plan' => 'None', 'expiry' => '—', 'spent' => 0, 'status' => 'Active', 'initials' => 'KN', 'tone' => 'teal'],
            ['id' => 4, 'name' => 'Rahul Verma', 'email' => 'rahul.verma@example.com', 'mobile' => '+91 98844 20913', 'joined' => '29 Nov 2026', 'plan' => 'None', 'expiry' => '—', 'spent' => 0, 'status' => 'Active', 'initials' => 'RV', 'tone' => 'amber'],
            ['id' => 5, 'name' => 'Sneha Iyer', 'email' => 'sneha.iyer@example.com', 'mobile' => '+91 97100 63358', 'joined' => '15 Oct 2026', 'plan' => 'Active', 'expiry' => '29 Dec 2026', 'spent' => 1497, 'status' => 'Active', 'initials' => 'SI', 'tone' => 'rose'],
            ['id' => 6, 'name' => 'Vikram Singh', 'email' => 'vikram.singh@example.com', 'mobile' => '+91 93450 88172', 'joined' => '28 Nov 2026', 'plan' => 'None', 'expiry' => '—', 'spent' => 0, 'status' => 'Inactive', 'initials' => 'VS', 'tone' => 'indigo'],
            ['id' => 7, 'name' => 'Meera Krishnan', 'email' => 'meera.k@example.com', 'mobile' => '+91 94440 31276', 'joined' => '20 Sep 2026', 'plan' => 'Expired', 'expiry' => '27 Nov 2026', 'spent' => 998, 'status' => 'Active', 'initials' => 'MK', 'tone' => 'teal'],
        ];
    }

    public static function subscriptions(): array
    {
        return [
            ['id' => 'SUB-2031', 'customer' => 'Priya Sharma', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '01 Dec 2026', 'expiry' => '31 Dec 2026', 'days_left' => 17, 'status' => 'Active'],
            ['id' => 'SUB-2030', 'customer' => 'Arjun Mehta', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '30 Nov 2026', 'expiry' => '30 Dec 2026', 'days_left' => 16, 'status' => 'Active'],
            ['id' => 'SUB-2029', 'customer' => 'Sneha Iyer', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '29 Nov 2026', 'expiry' => '29 Dec 2026', 'days_left' => 15, 'status' => 'Active'],
            ['id' => 'SUB-2028', 'customer' => 'Meera Krishnan', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '28 Oct 2026', 'expiry' => '27 Nov 2026', 'days_left' => 0, 'status' => 'Expired'],
            ['id' => 'SUB-2027', 'customer' => 'Sneha Iyer', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '29 Oct 2026', 'expiry' => '28 Nov 2026', 'days_left' => 0, 'status' => 'Expired'],
            ['id' => 'SUB-2026', 'customer' => 'Priya Sharma', 'plan' => 'Psychotherapist – 30 Days', 'amount' => 499, 'start' => '01 Nov 2026', 'expiry' => '30 Nov 2026', 'days_left' => 0, 'status' => 'Expired'],
        ];
    }

    public static function tickets(): array
    {
        return [
            ['id' => 'SR-318', 'customer' => 'Priya Sharma', 'subject' => 'Eye strain after long screen hours', 'category' => 'Exercise guidance', 'date' => '12 Dec 2026', 'status' => 'Answered', 'priority' => 'Normal'],
            ['id' => 'SR-317', 'customer' => 'Arjun Mehta', 'subject' => 'Trouble falling asleep before exams', 'category' => 'Sleep', 'date' => '11 Dec 2026', 'status' => 'Open', 'priority' => 'High'],
            ['id' => 'SR-316', 'customer' => 'Sneha Iyer', 'subject' => 'How often should I repeat breathing exercise?', 'category' => 'Exercise guidance', 'date' => '10 Dec 2026', 'status' => 'In Progress', 'priority' => 'Normal'],
            ['id' => 'SR-315', 'customer' => 'Priya Sharma', 'subject' => 'Unable to download receipt', 'category' => 'Billing', 'date' => '28 Nov 2026', 'status' => 'Closed', 'priority' => 'Low'],
            ['id' => 'SR-314', 'customer' => 'Meera Krishnan', 'subject' => 'Feeling anxious in the mornings', 'category' => 'Anxiety', 'date' => '25 Nov 2026', 'status' => 'Open', 'priority' => 'High'],
        ];
    }

    public static function thread(): array
    {
        return [
            ['from' => 'customer', 'name' => 'Priya Sharma', 'time' => '12 Dec 2026, 09:14 AM', 'text' => 'Hello Doctor, I work 9–10 hours on a laptop and my eyes feel heavy and dry by evening. I tried the eye exercises demo. How many times a day should I do it?'],
            ['from' => 'doctor', 'name' => 'Dr. Ananya Rao', 'time' => '12 Dec 2026, 01:40 PM', 'text' => 'Hi Priya, thank you for reaching out. Please repeat the routine 3 times a day — mid-morning, after lunch and late afternoon. Also follow the 20-20-20 rule: every 20 minutes, look at something 20 feet away for 20 seconds. If dryness continues for more than two weeks, please consult an eye specialist.'],
            ['from' => 'customer', 'name' => 'Priya Sharma', 'time' => '12 Dec 2026, 02:05 PM', 'text' => 'Thank you so much, I will follow this and update you next week.'],
        ];
    }

    public static function seoPages(): array
    {
        return [
            ['key' => 'home', 'page' => 'Home', 'url' => '/', 'title' => 'Psychotherapist – Online Therapy Exercises & Doctor Support', 'robots' => 'index, follow', 'score' => 96],
            ['key' => 'about', 'page' => 'About Us', 'url' => '/about', 'title' => 'About Psychotherapist | Our Approach to Mental Wellness', 'robots' => 'index, follow', 'score' => 91],
            ['key' => 'how-it-works', 'page' => 'How It Works', 'url' => '/how-it-works', 'title' => 'How Psychotherapist Works | 4 Simple Steps', 'robots' => 'index, follow', 'score' => 88],
            ['key' => 'demo', 'page' => 'Demo Video', 'url' => '/demo-video', 'title' => 'Eye Exercises Demo Video | Psychotherapist', 'robots' => 'index, follow', 'score' => 93],
            ['key' => 'plans', 'page' => 'Subscription Plans', 'url' => '/subscription-plans', 'title' => '₹499 / 30 Days Plan | Psychotherapist Subscription', 'robots' => 'index, follow', 'score' => 90],
            ['key' => 'contact', 'page' => 'Contact Us', 'url' => '/contact', 'title' => 'Contact Psychotherapist | Support & Enquiries', 'robots' => 'index, follow', 'score' => 84],
            ['key' => 'privacy', 'page' => 'Privacy Policy', 'url' => '/privacy-policy', 'title' => 'Privacy Policy | Psychotherapist', 'robots' => 'index, follow', 'score' => 72],
            ['key' => 'terms', 'page' => 'Terms & Conditions', 'url' => '/terms-and-conditions', 'title' => 'Terms & Conditions | Psychotherapist', 'robots' => 'index, follow', 'score' => 70],
            ['key' => 'refund', 'page' => 'Refund Policy', 'url' => '/refund-policy', 'title' => 'Refund Policy | Psychotherapist', 'robots' => 'noindex, follow', 'score' => 68],
        ];
    }

    public static function revenueChart(): array
    {
        return [
            'labels' => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'revenue' => [18463, 24451, 31437, 39920, 52396, 34431],
            'subscriptions' => [37, 49, 63, 80, 105, 69],
        ];
    }

    public static function badge(string $status): string
    {
        return match (strtolower($status)) {
            'success', 'active', 'paid', 'answered', 'published', 'free', 'available', 'resolved' => 'success',
            'pending', 'in progress', 'draft', 'normal' => 'warning',
            'failed', 'expired', 'inactive', 'high', 'cancelled' => 'danger',
            'open', 'premium' => 'primary',
            default => 'muted',
        };
    }
}
