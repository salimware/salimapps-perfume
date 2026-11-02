@if (!empty($config_whatsapp_status) && $config_whatsapp_status == '1' && !empty($config_whatsapp_phone))
@php
  $waPhone = preg_replace('/[^0-9]/', '', $config_whatsapp_phone);
  $waMsg = urlencode($config_whatsapp_message ?? 'Halo Admin');
  $waUrl = "https://wa.me/{$waPhone}?text={$waMsg}";
  $isLeft = ($config_whatsapp_position ?? 'right') === 'left';
@endphp
<style>
  #whatsapp-popup-widget {
    position: fixed;
    z-index: 99999;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }
  #whatsapp-popup-widget.position-right {
    bottom: 75px;
    right: 25px;
  }
  #whatsapp-popup-widget.position-left {
    bottom: 25px;
    left: 25px;
  }

  /* Trigger Button */
  .wa-float-btn {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: #25d366;
    color: #fff;
    border: none;
    outline: none;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .wa-float-btn:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
  }
  .wa-float-btn svg {
    width: 32px;
    height: 32px;
    fill: #ffffff;
    z-index: 2;
  }
  .wa-pulse-ring {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background-color: #25d366;
    opacity: 0.7;
    animation: wa-pulse-anim 2s infinite ease-out;
    z-index: 1;
  }
  @keyframes wa-pulse-anim {
    0% {
      transform: scale(1);
      opacity: 0.7;
    }
    100% {
      transform: scale(1.5);
      opacity: 0;
    }
  }

  /* Popup Card */
  .wa-popup-card {
    display: none;
    position: absolute;
    bottom: 72px;
    width: 330px;
    max-width: calc(100vw - 40px);
    background-color: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18);
    overflow: hidden;
    animation: wa-popup-slide 0.25s ease-out;
    z-index: 10;
  }
  #whatsapp-popup-widget.position-right .wa-popup-card {
    right: 0;
  }
  #whatsapp-popup-widget.position-left .wa-popup-card {
    left: 0;
  }
  @keyframes wa-popup-slide {
    from {
      opacity: 0;
      transform: translateY(12px) scale(0.96);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* Card Header */
  .wa-card-header {
    background: linear-gradient(135deg, #075e54 0%, #128c7e 100%);
    color: #ffffff;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    position: relative;
  }
  .wa-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    flex-shrink: 0;
  }
  .wa-avatar svg {
    width: 24px;
    height: 24px;
    fill: #ffffff;
  }
  .wa-header-meta {
    flex-grow: 1;
    overflow: hidden;
  }
  .wa-header-meta h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .wa-status-text {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.85);
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 2px;
  }
  .wa-online-dot {
    width: 8px;
    height: 8px;
    background-color: #4cd964;
    border-radius: 50%;
    display: inline-block;
  }
  .wa-close-btn {
    background: transparent;
    border: none;
    color: #ffffff;
    font-size: 22px;
    cursor: pointer;
    padding: 0 4px;
    line-height: 1;
    opacity: 0.8;
    transition: opacity 0.2s;
  }
  .wa-close-btn:hover {
    opacity: 1;
  }

  /* Card Body */
  .wa-card-body {
    background-color: #efeae2;
    background-image: radial-gradient(#d3cbbe 10%, transparent 11%);
    background-size: 16px 16px;
    padding: 20px 16px;
    min-height: 110px;
  }
  .wa-bubble {
    background-color: #ffffff;
    border-radius: 0 12px 12px 12px;
    padding: 12px 14px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
    position: relative;
    max-width: 90%;
  }
  .wa-bubble p {
    margin: 0;
    font-size: 13.5px;
    color: #303030;
    line-height: 1.45;
    word-wrap: break-word;
  }
  .wa-bubble-time {
    display: block;
    text-align: right;
    font-size: 11px;
    color: #888888;
    margin-top: 6px;
  }

  /* Card Footer */
  .wa-card-footer {
    background-color: #f7f7f7;
    padding: 12px 16px;
    border-top: 1px solid #ebebeb;
  }
  .wa-chat-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background-color: #25d366;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 600;
    font-size: 14px;
    padding: 10px 16px;
    border-radius: 25px;
    transition: background-color 0.2s ease, transform 0.15s ease;
    box-shadow: 0 2px 6px rgba(37, 211, 102, 0.35);
  }
  .wa-chat-link:hover {
    background-color: #20ba56;
    transform: translateY(-1px);
    color: #ffffff !important;
  }
  .wa-chat-link svg {
    width: 20px;
    height: 20px;
    fill: #ffffff;
  }

  /* Responsive Mobile Tweaks */
  @media (max-width: 768px) {
    #whatsapp-popup-widget.position-right {
      bottom: 70px;
      right: 16px;
    }
    #whatsapp-popup-widget.position-left {
      bottom: 20px;
      left: 16px;
    }
    .wa-float-btn {
      width: 54px;
      height: 54px;
    }
    .wa-float-btn svg {
      width: 28px;
      height: 28px;
    }
    .wa-popup-card {
      width: 290px;
      bottom: 66px;
    }
  }
</style>

<div id="whatsapp-popup-widget" class="{{ $isLeft ? 'position-left' : 'position-right' }}">
  <!-- Popup Card -->
  <div class="wa-popup-card" id="waPopupCard">
    <div class="wa-card-header">
      <div class="wa-avatar">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
      </div>
      <div class="wa-header-meta">
        <h4>{{ $config_whatsapp_title ?? 'Customer Support' }}</h4>
        <div class="wa-status-text">
          <span class="wa-online-dot"></span> Online
        </div>
      </div>
      <button type="button" class="wa-close-btn" id="waCloseBtn" aria-label="Tutup popup WhatsApp">&times;</button>
    </div>
    <div class="wa-card-body">
      <div class="wa-bubble">
        <p>{{ $config_whatsapp_description ?? 'Halo! Ada yang bisa kami bantu?' }}</p>
        <span class="wa-bubble-time">{{ date('H:i') }}</span>
      </div>
    </div>
    <div class="wa-card-footer">
      <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="wa-chat-link">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        Mulai Chat WhatsApp
      </a>
    </div>
  </div>

  <!-- Trigger Button -->
  <button type="button" class="wa-float-btn" id="waFloatBtn" aria-label="Buka Chat WhatsApp" title="Chat dengan Customer Support via WhatsApp">
    <span class="wa-pulse-ring"></span>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
  </button>
</div>

<script>
  (function () {
    const floatBtn = document.getElementById('waFloatBtn');
    const popupCard = document.getElementById('waPopupCard');
    const closeBtn = document.getElementById('waCloseBtn');
    const widget = document.getElementById('whatsapp-popup-widget');

    if (!floatBtn || !popupCard) return;

    function togglePopup() {
      const isVisible = popupCard.style.display === 'block';
      popupCard.style.display = isVisible ? 'none' : 'block';
    }

    function closePopup() {
      popupCard.style.display = 'none';
    }

    floatBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      togglePopup();
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        closePopup();
      });
    }

    document.addEventListener('click', function (e) {
      if (widget && !widget.contains(e.target)) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closePopup();
      }
    });
  })();
</script>
@endif

