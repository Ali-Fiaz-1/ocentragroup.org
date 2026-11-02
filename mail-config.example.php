<?php
/**
 * SMTP settings for the Contact and Careers forms.
 *
 * Copy this file to mail-config.php and fill in real values.
 * mail-config.php is ignored by git, so passwords never reach GitHub.
 * For Gmail, use an App Password (Google Account > Security > App passwords),
 * not the normal account password.
 */
return [
    'host'       => 'smtp.gmail.com',
    'port'       => 587,
    'username'   => 'your-account@gmail.com',
    'password'   => 'your-app-password',

    // Where form submissions are delivered
    'contact_to' => 'info@ocentragroup.org',
    'careers_to' => 'hr@ocentragroup.org',
];
