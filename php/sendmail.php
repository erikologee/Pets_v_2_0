<?php
// Contact form for Mama Beans Pet Care.
// 1. Put the address that should receive the messages here:
$to_email = '';
// 2. Upload the site to hosting that runs PHP. GitHub Pages does not.

header('Content-Type: application/json; charset=utf-8');

function reply($type, $text, $status = 200) {
	http_response_code($status);
	echo json_encode(array('type' => $type, 'text' => $text));
	exit;
}

function field($name, $limit = 200) {
	$value = isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : '';
	// One line only, so nothing can be added to the email headers.
	return substr(trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value)), 0, $limit);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	reply('error', 'Please use the contact form.', 405);
}
if (field('website') !== '') { // Hidden field that only spam bots fill in.
	reply('message', 'Thank you for your message.');
}

$name = field('user_name');
$email = field('user_email');
$message = isset($_POST['message']) && is_string($_POST['message']) ? substr(trim($_POST['message']), 0, 5000) : '';

if ($name === '') {
	reply('error', 'Please enter your name.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	reply('error', 'Please enter a valid email address.');
}
if ($message === '') {
	reply('error', 'Please write a message.');
}
if (!filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
	reply('error', 'Sorry, this form is not set up yet, so your message was not sent.');
}

$body = "Name: $name\r\nEmail: $email\r\nPhone: " . field('user_phone')
	. "\r\nService: " . field('service') . "\r\nDates: " . field('dates') . "\r\nPet: " . field('pet')
	. "\r\n\r\n" . $message;
$headers = "From: Mama Beans website <$to_email>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";

if (mail($to_email, 'New message from the Mama Beans website', $body, $headers)) {
	reply('message', 'Thank you for your message. We will get back to you soon.');
}
reply('error', 'Sorry, your message could not be sent. Please try again later.');
