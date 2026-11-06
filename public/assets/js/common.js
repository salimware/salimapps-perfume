function getURLVar(key) {
	var value = [];

	var query = String(document.location).split('?');

	if (query[1]) {
		var part = query[1].split('&');

		for (i = 0; i < part.length; i++) {
			var data = part[i].split('=');

			if (data[0] && data[1]) {
				value[data[0]] = data[1];
			}
		}

		if (value[key]) {
			return value[key];
		} else {
			return '';
		}
	}
}

$(document).ready(function() {
	// tooltip remove
	$('[data-bs-toggle=\'tooltip\']').on('remove', function() {
		$(this).tooltip('destroy');
	});

	// Tooltip remove fixed
	$(document).on('click', '[data-bs-toggle=\'tooltip\']', function(e) {
		$('body > .tooltip').remove();
	});
	
	$('#button-menu').on('click', function(e) {
		e.preventDefault();
		
		$('#column-left').toggleClass('active');
	});

	// Set last page opened on the menu
	$('#menu a[href]').on('click', function() {
		if ($(this).attr('href') != 'javascript:;') sessionStorage.setItem('menu', $(this).attr('href'));
	});

	if (!sessionStorage.getItem('menu')) {
		$('#menu #dashboard').addClass('active');
	} else {
		// Sets active and open to selected page in the left column menu.
		$('#menu a[href=\'' + sessionStorage.getItem('menu') + '\']').parent().addClass('active');
	}

	$('#menu a[href=\'' + sessionStorage.getItem('menu') + '\']').parents('div').addClass('show');
	$('#menu a[href=\'' + sessionStorage.getItem('menu') + '\']').parents('ul').addClass('subnav');
	$('#menu a[href=\'' + sessionStorage.getItem('menu') + '\']').parents('li').addClass('active');
	$('#menu a[href=\'' + sessionStorage.getItem('menu') + '\']').addClass('active');
	
	// Image Manager
	$(document).on('click', 'a[data-bs-toggle="image"]', function(e) {
	    e.preventDefault();
	    
	    var $element = $(this);
	    var popover = bootstrap.Popover.getInstance($element[0]); // Ambil popover instance

	    // Tutup popover jika sudah ada
	    if (popover) {
	        popover.toggle();
	        return;
	    }

	    // Buat popover baru
	    var newPopover = new bootstrap.Popover($element[0], {
	        html: true,
	        placement: 'right',
	        trigger: 'manual',
	        sanitize: false,
	        content: function() {
	            return '<button type="button" id="button-image" class="btn btn-primary" data-target="' + $element.attr('id') + '"><i class="fa fa-folder-open"></i></button> ' +
	                   '<button type="button" id="button-clear" class="btn btn-danger" data-target="' + $element.attr('id') + '"><i class="fa fa-ban"></i></button>';
	        }
	    });

	    newPopover.show();

	    // Pastikan event hanya terjadi sekali dan hanya pada elemen yang dipilih
	    $(document).off('click', '#button-image').on('click', '#button-image', function() {
	        var targetId = $(this).data('target'); // Ambil target ID gambar
	        var $target = $('#' + targetId); // Dapatkan elemen gambar yang sesuai
	        var $button = $(this);
	        var $icon = $button.find('> i');

	        var targetInput = $target.parent().find('input');
	        if (!targetInput.length || !targetInput.attr('id')) {
	            targetInput = $target.closest('div').parent().find('input[type="hidden"]');
	        }
	        var targetInputId = targetInput.attr('id') || 'input-image';

	        $('#modal-image').remove();

	        $.ajax({
	            url: '/filemanager?target=' + targetInputId + '&thumb=' + $target.attr('id'),
	            dataType: 'html',
	            beforeSend: function() {
	                $button.prop('disabled', true);
	                if ($icon.length) {
	                    $icon.attr('class', 'fa fa-circle-o-notch fa-spin');
	                }
	            },
	            complete: function() {
	                $button.prop('disabled', false);
	                if ($icon.length) {
	                    $icon.attr('class', 'fa fa-pencil');
	                }
	            },
	            success: function(html) {
	                $('body').append('<div id="modal-image" class="modal">' + html + '</div>');
	                $('#modal-image').modal('show');
	            }
	        });

	        newPopover.hide();
	    });

	    $(document).off('click', '#button-clear').on('click', '#button-clear', function() {
	        var targetId = $(this).data('target'); // Ambil target ID gambar
	        var $target = $('#' + targetId); // Dapatkan elemen gambar yang sesuai

	        $target.find('img').attr('src', $target.find('img').attr('data-placeholder'));
	        $target.parent().find('input').val('');
	        newPopover.hide();
	    });
	});

});

// Autocomplete */
(function($) {
	$.fn.autocomplete = function(option) {
		return this.each(function() {
			var $this = $(this);
			var $dropdown = $('<ul class="dropdown-menu" />');

			this.timer = null;
			this.items = [];

			$.extend(this, option);

			$this.attr('autocomplete', 'off');

			// Focus
			$this.on('focus', function() {
				this.request();
			});

			// Blur
			$this.on('blur', function() {
				setTimeout(function(object) {
					object.hide();
				}, 200, this);
			});

			// Keydown
			$this.on('keydown', function(event) {
				switch(event.keyCode) {
					case 27: // escape
						this.hide();
						break;
					default:
						this.request();
						break;
				}
			});

			// Click
			this.click = function(event) {
				event.preventDefault();

				var value = $(event.target).parent().attr('data-value');

				if (value && this.items[value]) {
					this.select(this.items[value]);
				}
			}

			// Show
			this.show = function() {
				var pos = $this.position();

				$dropdown.css({
					top: pos.top + $this.outerHeight(),
					left: pos.left
				});

				$dropdown.show();
			}

			// Hide
			this.hide = function() {
				$dropdown.hide();
			}

			// Request
			this.request = function() {
				clearTimeout(this.timer);

				this.timer = setTimeout(function(object) {
					object.source($(object).val(), $.proxy(object.response, object));
				}, 200, this);
			}

			// Response
			this.response = function(json) {
				var html = '';
				var category = {};
				var name;
				var i = 0, j = 0;

				if (json.length) {
					for (i = 0; i < json.length; i++) {
						// update element items
						this.items[json[i]['value']] = json[i];

						if (!json[i]['category']) {
							// ungrouped items
							html += '<li data-value="' + json[i]['value'] + '"><a href="#">' + json[i]['label'] + '</a></li>';
						} else {
							// grouped items
							name = json[i]['category'];
							if (!category[name]) {
								category[name] = [];
							}

							category[name].push(json[i]);
						}
					}

					for (name in category) {
						html += '<li class="dropdown-header">' + name + '</li>';

						for (j = 0; j < category[name].length; j++) {
							html += '<li data-value="' + category[name][j]['value'] + '"><a href="#">&nbsp;&nbsp;&nbsp;' + category[name][j]['label'] + '</a></li>';
						}
					}
				}

				if (html) {
					this.show();
				} else {
					this.hide();
				}

				$dropdown.html(html);
			}

			$dropdown.on('click', '> li > a', $.proxy(this.click, this));
			$this.after($dropdown);
		});
	}
})(window.jQuery);
