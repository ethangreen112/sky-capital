<?php
declare(strict_types=1);

function render_inquiry_email(array $data): string
{
    $escape = static function (string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };

    $firstName = $escape((string)($data['first_name'] ?? ''));
    $lastName = $escape((string)($data['last_name'] ?? ''));
    $fullName = trim($firstName . ' ' . $lastName);
    $email = $escape((string)($data['email'] ?? ''));
    $rawPhone = (string)($data['phone'] ?? '');
    $phone = $escape($rawPhone);
    $phoneHref = $escape(preg_replace('/[^0-9+]/', '', $rawPhone) ?? '');
    $loanGoal = $escape((string)($data['loan_goal'] ?? ''));
    $message = nl2br($escape((string)($data['message'] ?? '')));
    $submittedAt = $escape((string)($data['submitted_at'] ?? ''));
    $ipAddress = $escape((string)($data['ip_address'] ?? ''));

    return <<<HTML
<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Sky Capital Inquiry</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f8f6; font-family:Arial, Helvetica, sans-serif; color:#171717;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin:0; padding:0; background-color:#f4f8f6;">
    <tr>
      <td align="center" style="padding:28px 12px;">
        <table role="presentation" width="640" cellpadding="0" cellspacing="0" border="0" style="width:640px; max-width:100%; background-color:#ffffff; border:1px solid #d8e9df; border-radius:14px; overflow:hidden;">
          <tr>
            <td style="padding:0;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background-color:#123524;">
                <tr>
                  <td style="padding:28px 30px; background-color:#123524;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                      <tr>
                        <td style="font-size:24px; line-height:30px; font-weight:700; color:#ffffff; letter-spacing:0.5px;">
                          SKY CAPITAL
                        </td>
                        <td align="right" style="font-size:13px; line-height:20px; color:#cfe8da;">
                          New Website Inquiry
                        </td>
                      </tr>
                    </table>
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin-top:18px;">
                      <tr>
                        <td style="font-size:30px; line-height:38px; font-weight:700; color:#ffffff;">
                          New inquiry from {$fullName}
                        </td>
                      </tr>
                      <tr>
                        <td style="padding-top:8px; font-size:15px; line-height:24px; color:#e6f3ec;">
                          A visitor submitted the Sky Capital inquiry form. Review the details below and follow up while the lead is warm.
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 30px 8px; background-color:#ffffff;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border:1px solid #d8e9df; border-radius:12px; overflow:hidden;">
                <tr>
                  <td style="padding:16px 18px; background-color:#eaf7ef; font-size:14px; line-height:20px; font-weight:700; color:#123524;">
                    Contact Details
                  </td>
                </tr>
                <tr>
                  <td style="padding:0;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                      <tr>
                        <td width="34%" style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:13px; line-height:20px; font-weight:700; color:#1D6746;">Name</td>
                        <td style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:14px; line-height:20px; color:#171717;">{$fullName}</td>
                      </tr>
                      <tr>
                        <td width="34%" style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:13px; line-height:20px; font-weight:700; color:#1D6746;">Email</td>
                        <td style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:14px; line-height:20px; color:#171717;"><a href="mailto:{$email}" style="color:#1D6746; text-decoration:none;">{$email}</a></td>
                      </tr>
                      <tr>
                        <td width="34%" style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:13px; line-height:20px; font-weight:700; color:#1D6746;">Phone</td>
                        <td style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:14px; line-height:20px; color:#171717;"><a href="tel:{$phoneHref}" style="color:#1D6746; text-decoration:none;">{$phone}</a></td>
                      </tr>
                      <tr>
                        <td width="34%" style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:13px; line-height:20px; font-weight:700; color:#1D6746;">Loan Goal</td>
                        <td style="padding:14px 18px; border-top:1px solid #d8e9df; font-size:14px; line-height:20px; color:#171717;">{$loanGoal}</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:18px 30px 8px; background-color:#ffffff;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border:1px solid #d8e9df; border-radius:12px; overflow:hidden;">
                <tr>
                  <td style="padding:16px 18px; background-color:#eaf7ef; font-size:14px; line-height:20px; font-weight:700; color:#123524;">
                    Inquiry Message
                  </td>
                </tr>
                <tr>
                  <td style="padding:18px; border-top:1px solid #d8e9df; font-size:15px; line-height:25px; color:#222222; background-color:#ffffff;">
                    {$message}
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:18px 30px 26px; background-color:#ffffff;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background-color:#f8fbf9; border:1px solid #d8e9df; border-radius:12px;">
                <tr>
                  <td style="padding:16px 18px; font-size:13px; line-height:22px; color:#4f6358;">
                    <strong style="color:#123524;">Submitted:</strong> {$submittedAt}<br>
                    <strong style="color:#123524;">IP Address:</strong> {$ipAddress}
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:22px 30px; background-color:#123524;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                <tr>
                  <td style="font-size:13px; line-height:21px; color:#dceee5;">
                    Sky Capital<br>
                    4242 Six Forks Rd, Suite 1550 Raleigh, NC 27609
                  </td>
                  <td align="right" style="font-size:13px; line-height:21px; color:#dceee5;">
                    <a href="tel:9197205875" style="color:#ffffff; text-decoration:none;">(919) 720-5875</a><br>
                    <a href="mailto:chris@skycapitalq.com" style="color:#ffffff; text-decoration:none;">chris@skycapitalq.com</a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
}
