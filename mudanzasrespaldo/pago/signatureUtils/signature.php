<?php

include_once "utils.php";

class Signature {
	/******  AES Function  ******/
static function encrypt_AES($data, $key) {
    $keyDecoded = base64_decode($key);
    $fixedKey = substr($keyDecoded, 0, 16);
    $cipher = openssl_encrypt($data, "aes-128-cbc", $fixedKey, OPENSSL_RAW_DATA, "\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0");
    return $cipher;
}

	static function mac256($data, $key) {
		$sha = hash_hmac('sha256', $data, $key, true);
		return $sha;
	}

	static function createMerchantSignature($key, $data, $diversifyingFactor) {
		// Se diversifica la clave con el Número de Pedido
		$key = self::encrypt_AES($diversifyingFactor, $key);

		// MAC256 del parámetro Ds_Parameters que envía Redsys
		$res = self::mac256($data, $key);

		// Se codifican los datos Base64
		return Utils::base64_url_encode_safe($res);
	}

	static function checkSignatures($sig1, $sig2) {
		if (strcasecmp($sig1, $sig2) !== 0) {
			throw new Exception("Integrity failure. The received signature does not match the calculated one.");
		}
	}
}

?>