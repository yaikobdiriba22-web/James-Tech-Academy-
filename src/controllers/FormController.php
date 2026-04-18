<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class FormController
{
    public function contact(): void
    {
        $this->handle('contact', [
            'name'    => 'required|string|max:120',
            'email'   => 'required|email',
            'phone'   => 'string|max:40',
            'subject' => 'string|max:160',
            'message' => 'required|string|max:4000',
        ]);
    }

    public function enroll(): void
    {
        $this->handle('enrollment', [
            'parent'  => 'required|string|max:120',
            'email'   => 'required|email',
            'phone'   => 'string|max:40',
            'name'    => 'required|string|max:120',
            'age'     => 'required|string|max:10',
            'course'  => 'required|string|max:120',
            'message' => 'string|max:4000',
        ]);
    }

    public function quote(): void
    {
        $this->handle('quote', [
            'name'    => 'required|string|max:120',
            'email'   => 'required|email',
            'phone'   => 'string|max:40',
            'company' => 'string|max:120',
            'service' => 'required|string|max:120',
            'budget'  => 'string|max:60',
            'website' => 'string|max:255',
            'message' => 'required|string|max:4000',
        ]);
    }

    public function newsletter(): void
    {
        $this->handle('newsletter', [
            'email' => 'required|email',
        ]);
    }

    public function thanks(): void
    {
        view('thanks', ['page' => 'thanks']);
    }

    // ----------------------------------------------------------------------

    /**
     * @param array<string,string> $rules
     */
    private function handle(string $type, array $rules): void
    {
        $token = $_POST['_csrf'] ?? '';
        if (!csrf_verify($token)) {
            flash('error', t('common.invalid_csrf'));
            $this->back();
            return;
        }

        // Honeypot
        if (!empty($_POST['website_hp'])) {
            redirect('/thanks');
        }

        $data   = [];
        $errors = [];
        foreach ($rules as $field => $rule) {
            $value = trim((string) ($_POST[$field] ?? ''));
            foreach (explode('|', $rule) as $r) {
                if ($r === 'required' && $value === '') {
                    $errors[$field] = t('common.required');
                    break;
                }
                if ($r === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'invalid email';
                    break;
                }
                if (str_starts_with($r, 'max:')) {
                    $n = (int) substr($r, 4);
                    if (strlen($value) > $n) {
                        $value = substr($value, 0, $n);
                    }
                }
            }
            $data[$field] = $value;
        }

        if (!empty($errors)) {
            $_SESSION['_old']    = $data;
            $_SESSION['_errors'] = $errors;
            flash('error', t('common.error'));
            $this->back();
            return;
        }

        $this->persist($type, $data);
        $this->notify($type, $data);

        flash('success', t('common.success'));
        redirect('/thanks');
    }

    /**
     * @param array<string,string> $data
     */
    private function persist(string $type, array $data): void
    {
        try {
            $db  = require __DIR__ . '/../config/db.php';
            if (!($db instanceof \PDO)) {
                return;
            }
            $stmt = $db->prepare(
                'INSERT INTO submissions (type, payload, ip, user_agent, lang, created_at)
                 VALUES (:type, :payload, :ip, :ua, :lang, NOW())'
            );
            $stmt->execute([
                ':type'    => $type,
                ':payload' => json_encode($data, JSON_UNESCAPED_UNICODE),
                ':ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
                ':ua'      => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                ':lang'    => locale(),
            ]);
        } catch (\Throwable $e) {
            // DB optional - log and keep going
            error_log('[james-tech] DB insert failed: ' . $e->getMessage());
        }
    }

    /**
     * @param array<string,string> $data
     */
    private function notify(string $type, array $data): void
    {
        $host = (string) config('mail.host');
        if ($host === '') {
            return;
        }
        if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            return;
        }
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = (string) config('mail.username');
            $mail->Password   = (string) config('mail.password');
            $mail->SMTPSecure = (string) config('mail.encryption');
            $mail->Port       = (int) config('mail.port');
            $mail->CharSet    = 'UTF-8';
            $mail->setFrom((string) config('mail.from'), (string) config('mail.from_name'));
            $mail->addAddress((string) config('mail.to'));
            if (!empty($data['email'])) {
                $mail->addReplyTo($data['email'], $data['name'] ?? ($data['parent'] ?? ''));
            }
            $mail->Subject = '[James Tech] New ' . ucfirst($type) . ' submission';
            $body = "New {$type} submission:\n\n";
            foreach ($data as $k => $v) {
                $body .= ucfirst($k) . ': ' . $v . "\n";
            }
            $mail->Body = $body;
            $mail->send();
        } catch (\Throwable $e) {
            error_log('[james-tech] Mail send failed: ' . $e->getMessage());
        }
    }

    private function back(): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '/';
        $p   = parse_url($ref);
        redirect($p['path'] ?? '/');
    }
}
