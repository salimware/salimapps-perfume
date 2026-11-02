<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Crypt;

class Cryptography {

	public static function encryptString($string)
	{
		$encrypted = Crypt::encryptString($string);
		$shortEncrypted = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($encrypted));
		
		return $shortEncrypted;
	}

	public static function decryptString($string)
	{
		$decoded = base64_decode(str_replace(['-', '_'], ['+', '/'], $string));
		$decrypted = Crypt::decryptString($decoded);

		return $decrypted;
	}
}