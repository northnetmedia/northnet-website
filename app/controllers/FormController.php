<?php
declare(strict_types=1);

final class FormController
{
    public const ORG_SIZES  = ['1-9' => '1–9 people', '10-24' => '10–24 people', '25-49' => '25–49 people', '50-99' => '50–99 people', '100+' => '100+ people'];
    public const INTERESTS  = [
        'advisory'  => 'Business modernization & advisory',
        'websites'  => 'Websites & digital growth',
        'ai'        => 'AI, automation & productivity',
        'support'   => 'Ongoing optimization & support',
        'unsure'    => 'Not sure yet — help me figure it out',
    ];
    public const TIMELINES  = ['asap' => 'As soon as possible', '3mo' => 'Within 3 months', '3-6mo' => 'In 3–6 months', '6mo+' => '6+ months', 'exploring' => 'Just exploring'];
    public const INVESTMENT = ['under-5k' => 'Under $5,000', '5-15k' => '$5,000–$15,000', '15-50k' => '$15,000–$50,000', '50k+' => '$50,000+', 'unsure' => 'Not sure yet'];

    public const NEWSLETTER_CONSENT = 'I agree to receive Northnet Insights and occasional updates by email from Northnet Media (Brockville, ON, info@northnetmedia.com). I can unsubscribe at any time.';

    public static function contactForm(array $errors = [], array $old = []): string
    {
        $interest = $_GET['interest'] ?? null;
        if (!$old && $interest && isset(self::INTERESTS[$interest])) {
            $old['interests'] = [$interest];
        }
        return view('pages/contact', [
            'page' => [
                'title' => 'Speak With a Modernization Expert | Northnet',
                'description' => 'Tell us about your goals and challenges. A Northnet modernization expert will help you understand what matters most and where to focus next. Call 613-342-1697 or send us a message.',
                'canonical' => '/contact',
                'schema' => [
                    Schema::breadcrumbs([['Contact', '/contact']]),
                    ['@type' => 'ContactPage', 'url' => url('/contact'), 'about' => ['@id' => Schema::orgId()]],
                ],
                'breadcrumbs' => [['Speak With a Modernization Expert', '/contact']],
            ],
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    public static function contactSubmit(): string
    {
        $in = static fn(string $k, int $max = 255): string => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);

        $data = [
            'name'         => $in('name', 150),
            'email'        => strtolower($in('email', 190)),
            'phone'        => $in('phone', 60),
            'organization' => $in('organization', 190),
            'role_title'   => $in('role_title', 150),
            'website'      => $in('website', 255),
            'org_size'     => $in('org_size', 40),
            'timeline'     => $in('timeline', 60),
            'investment'   => $in('investment', 60),
            'message'      => $in('message', 5000),
        ];
        $interests = array_values(array_intersect((array) ($_POST['interests'] ?? []), array_keys(self::INTERESTS)));
        $consent = !empty($_POST['marketing_consent']);

        // --- Spam checks: honeypot + signed timing token + rate limit ---
        $isBot = ($_POST['company_url'] ?? '') !== '' || !verify_form_token($_POST['_token'] ?? null);

        $errors = [];
        if ($data['name'] === '') $errors['name'] = 'Please tell us your name.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
        if ($data['organization'] === '') $errors['organization'] = 'Please tell us your organization.';
        if (mb_strlen($data['message']) < 10) $errors['message'] = 'Please share a little about what you\'d like to improve.';
        if ($data['org_size'] !== '' && !isset(self::ORG_SIZES[$data['org_size']])) $data['org_size'] = '';
        if ($data['timeline'] !== '' && !isset(self::TIMELINES[$data['timeline']])) $data['timeline'] = '';
        if ($data['investment'] !== '' && !isset(self::INVESTMENT[$data['investment']])) $data['investment'] = '';
        if ($data['website'] !== '' && !preg_match('#^https?://#i', $data['website'])) $data['website'] = 'https://' . $data['website'];

        if ($errors) {
            http_response_code(422);
            return self::contactForm($errors, $data + ['interests' => $interests, 'marketing_consent' => $consent]);
        }

        if (!RateLimiter::attempt('contact:' . client_ip(), 5, 3600)) {
            http_response_code(429);
            return self::contactForm(['form' => 'You\'ve sent several messages recently. Please call us at ' . config('company.phone') . ' or try again later.'], $data + ['interests' => $interests]);
        }

        $id = DB::insert('submissions', $data + [
            'form'              => 'contact',
            'interests'         => implode(',', $interests),
            'marketing_consent' => $consent ? 1 : 0,
            'source_page'       => mb_substr((string) ($_POST['source_page'] ?? '/contact'), 0, 255),
            'referrer'          => mb_substr((string) ($_POST['referrer'] ?? ''), 0, 500),
            'utm'               => mb_substr((string) ($_POST['utm'] ?? ''), 0, 500),
            'ip_address'        => client_ip(),
            'user_agent'        => mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'status'            => $isBot ? 'spam' : 'new',
        ]);

        // Bots get the same thank-you page, but no emails are sent.
        if (!$isBot) {
            if ($consent) {
                self::addSubscriber($data['email'], $data['name'], '/contact');
            }
            $sent = self::notifyTeam($id, $data, $interests);
            if ($sent) {
                DB::query('UPDATE submissions SET email_sent = 1 WHERE id = ?', [$id]);
            }
            if (config('mail.send_confirmation')) {
                self::confirmToVisitor($data);
            }
        }

        redirect('/thank-you', 303);
    }

    public static function subscribe(): string
    {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $back = self::safeBackPath();
        $ok = filter_var($email, FILTER_VALIDATE_EMAIL)
            && !empty($_POST['consent'])
            && ($_POST['company_url'] ?? '') === ''
            && verify_form_token($_POST['_token'] ?? null)
            && RateLimiter::attempt('subscribe:' . client_ip(), 5, 3600);

        if ($ok) {
            self::addSubscriber($email, null, $back);
        }
        redirect($back . (str_contains($back, '?') ? '&' : '?') . 'subscribed=' . ($ok ? '1' : '0') . '#newsletter', 303);
    }

    public static function unsubscribe(): string
    {
        $token = (string) ($_GET['t'] ?? '');
        $done = false;
        if (preg_match('/^[a-f0-9]{32}$/', $token)) {
            DB::query('UPDATE subscribers SET unsubscribed_at = NOW() WHERE unsubscribe_token = ? AND unsubscribed_at IS NULL', [$token]);
            $done = true;
        }
        return view('pages/unsubscribe', ['page' => ['title' => 'Unsubscribe | Northnet', 'noindex' => true, 'canonical' => '/unsubscribe'], 'done' => $done]);
    }

    // ---------------------------------------------------------------------------

    private static function addSubscriber(string $email, ?string $name, string $source): void
    {
        DB::query(
            'INSERT INTO subscribers (email, name, consent_text, source_page, ip_address, unsubscribe_token)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE unsubscribed_at = NULL, consent_text = VALUES(consent_text), source_page = VALUES(source_page)',
            [$email, $name, self::NEWSLETTER_CONSENT, $source, client_ip(), bin2hex(random_bytes(16))]
        );
    }

    private static function safeBackPath(): string
    {
        $ref = (string) ($_POST['source_page'] ?? '/');
        return preg_match('#^/[A-Za-z0-9/_\-]*$#', $ref) ? $ref : '/';
    }

    private static function notifyTeam(int $id, array $d, array $interests): bool
    {
        $rows = [
            'Name' => $d['name'],
            'Email' => $d['email'],
            'Phone' => $d['phone'],
            'Organization' => $d['organization'],
            'Role' => $d['role_title'],
            'Website' => $d['website'],
            'Organization size' => self::ORG_SIZES[$d['org_size']] ?? '',
            'Interested in' => implode(', ', array_map(fn($i) => self::INTERESTS[$i], $interests)),
            'Timeline' => self::TIMELINES[$d['timeline']] ?? '',
            'Investment range' => self::INVESTMENT[$d['investment']] ?? '',
        ];
        $rows = array_filter($rows, fn($v) => $v !== '');
        $adminUrl = url('/admin/submissions/' . $id);

        $html = '<div style="font-family:Arial,sans-serif;color:#172B50;max-width:640px">'
            . '<h2 style="margin:0 0 12px">New modernization conversation request</h2><table cellpadding="6" style="border-collapse:collapse;width:100%">';
        foreach ($rows as $k => $v) {
            $html .= '<tr><td style="border-bottom:1px solid #e5e7eb;font-weight:bold;width:170px;vertical-align:top">' . e($k) . '</td><td style="border-bottom:1px solid #e5e7eb">' . e($v) . '</td></tr>';
        }
        $html .= '</table><h3 style="margin:20px 0 6px">What they want to improve</h3><p style="white-space:pre-wrap;margin:0">' . e($d['message']) . '</p>'
            . '<p style="margin-top:24px"><a href="' . e($adminUrl) . '" style="background:#EC8009;color:#172B50;padding:10px 16px;text-decoration:none;font-weight:bold;border-radius:6px">View in admin</a></p></div>';

        $text = "New modernization conversation request\n\n";
        foreach ($rows as $k => $v) {
            $text .= "$k: $v\n";
        }
        $text .= "\nWhat they want to improve:\n{$d['message']}\n\nView in admin: $adminUrl\n";

        $subject = 'New lead: ' . $d['name'] . ' — ' . $d['organization'];
        return Mailer::send(config('mail.notify_to'), $subject, $html, $text, $d['email']);
    }

    private static function confirmToVisitor(array $d): void
    {
        $first = e(explode(' ', $d['name'])[0]);
        $phone = config('company.phone');
        $html = '<div style="font-family:Arial,sans-serif;color:#172B50;max-width:600px;line-height:1.6">'
            . "<p>Hi $first,</p>"
            . '<p>Thank you for reaching out to Northnet. We\'ve received your message and a member of our team will be in touch within one business day.</p>'
            . '<p>In the meantime, if anything is urgent you can reach us at <a href="tel:+16133421697">' . e($phone) . '</a>.</p>'
            . '<p>Talk soon,<br>The Northnet team</p>'
            . '<p style="font-size:12px;color:#5b6475;border-top:1px solid #e5e7eb;padding-top:12px">Northnet Media · Brockville, Ontario · <a href="' . e(url('/')) . '">northnetmedia.com</a></p></div>';
        $text = "Hi " . explode(' ', $d['name'])[0] . ",\n\nThank you for reaching out to Northnet. We've received your message and a member of our team will be in touch within one business day.\n\nIf anything is urgent you can reach us at $phone.\n\nTalk soon,\nThe Northnet team\n\nNorthnet Media · Brockville, Ontario · northnetmedia.com\n";
        Mailer::send([$d['email']], 'We received your message — Northnet', $html, $text, config('company.email'));
    }
}
