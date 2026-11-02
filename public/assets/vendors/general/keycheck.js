// JavaScript Keyboard Check Function
function keyCheck(e, mode) {
	var key; var keychar; var ctrlkey;
	if (window.event) {
		key = window.event.keyCode;
		ctrlkey = window.event.ctrlKey;
	} else if (e) {
		key = e.which;
		ctrlkey = e.ctrlKey;
	}
	keychar = String.fromCharCode(key).toUpperCase();
	//8 = backspace, 9 = tab, 13 = Enter, 27 = Escape
	if ((ctrlkey && keychar == 'V') || (ctrlkey && keychar == 'C') || 
		(key == null || key == 0 || key == 8 || key == 9 || key == 13 || key == 27)) {
		return true;
	}
	switch (mode) 
	{
	case 0: //digits
		if (("0123456789").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 1: //positive number
		if (("0123456789./*").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 2: //positive or negative number
		if (("0123456789.-/*").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 3: //phone and fax number
		if (("0123456789/-()+,; ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 4: //bank account number
		if (("0123456789-.").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 5: //capital letters
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 6: //alphanumeric
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 7: //alphanumeric (account code)
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789.").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 8: //alphanumeric with space
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 9: //alphanumeric with space
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789. ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 10: //email with space
		if (("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@.,; ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 11: //email with space
		if (("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789`~!@#$%^&*()-_=+[{]}|;:,<.>/? ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 12: //alphanumeric with space
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789- ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 13: //time
		if (("0123456789:").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 14: //NPWP
		if (("0123456789.-").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 15: //Positive Number
		if (("0123456789.").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 16: //Integer Number
		if (("0123456789-").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 17: //positive number
		if (("0123456789/*").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 18: //Positive Number
		if (("0123456789., ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 19: //Lens Base
		if (("B0123456789.").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 20:
		if (("0123456789. -Mm").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 21:
		if (("0123456789. /").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 22:
		if (("0123456789, ").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 23:
		if (("ABCabc").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}
	case 24: //alphanumeric
		if (("ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789").indexOf(keychar) > -1) {
			return true;
			break;
		} else {
			return false;
			break;
		}		
	}
}