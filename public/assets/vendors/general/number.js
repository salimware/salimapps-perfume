// JavaScript Number Functions

// Format number showing commas
// Example : addCommas(1000) -> 1,000.00
function addCommasDecimal(number, style = '')
{
	number = $.trim(number);
	if (number==0 || number == '') {
		if (style=="-") {
			return "-";
		} else {
			if (style == 1) {
				return '0.0';
			} else if (style == 2) {
				return '0.00';
			} else {
				return 0;
			}
		}
	} else {
		number += '';
		x = number.split('.');
		x1 = x[0];
		x2 = x.length > 1 ? '.' + x[1] : '.00';
		var rgx = /(\d+)(\d{3})/;
		while (rgx.test(x1)) {
			x1 = x1.replace(rgx, '$1' + ',' + '$2');
		}
		return x1 + x2;
	}
}

function addCommas(nStr)
{
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}

// Remove non-numeric string from a number format
// Example : stripNonNumeric(-12,000.25) -> -12000.25
function stripNonNumeric(str)
{
	str = $.trim(str);
	str += '';
	var rgx = /^\d|\.|-$/;
	var out = '';
	for( var i = 0; i < str.length; i++ )
	{
		if( rgx.test( str.charAt(i) ) ){
			if( !( ( str.charAt(i) == '.' && out.indexOf( '.' ) != -1 ) ||
				 ( str.charAt(i) == '-' && out.length != 0 ) ) ){
				out += str.charAt(i);
			}
		}
	}
	return out;
}

// Round number to specified decimal
// Example : roundNumber(1250.3445,2) -> 1250.34
function roundNumber(num, dec) {
	num = $.trim(num);
	if (num == '') num = 0;
	num = parseFloat(stripNonNumeric(num),10);
	return Math.round(num*Math.pow(10,dec))/Math.pow(10,dec);
}

// Format number with leading zeros
// Example : zeroFill(2,3) --> 002
function zeroFill(number,width) {
	number = $.trim(number);
	width -= number.toString().length;
	if ( width > 0 ) {
		return new Array( width + (/\./.test( number ) ? 2 : 1) ).join( '0' ) + number;
	}
	return number;
}

function calc(equation) {
	equation = $.trim(equation);
	if (equation == '') equation = 0;
	var m = equation.indexOf('*');
	var d = equation.indexOf('/');
	if (m == -1 && d == -1) {
		return parseFloat(stripNonNumeric(equation),10);
		
	} else {
		return eval(equation);
	}
	
}