<section id="faq-{{ $section->section_id }}" class="faq section-bg py-5">
  <div class="container" data-aos="fade-up">

    <div class="section-title text-center mb-5">
      <h2>{{ $section->section_name }}</h2>
      @if(!empty($data['subtitle']))
        <p class="text-muted">{{ $data['subtitle'] }}</p>
      @endif
    </div>

    <div class="faq-list">
      <ul>
        @foreach($data['items'] ?? [] as $index => $item)
        <li data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
          <i class="bx bx-help-circle icon-help"></i>
          <a data-bs-toggle="collapse" class="{{ $index === 0 ? '' : 'collapsed' }}" data-bs-target="#faq-list-{{ $section->section_id }}-{{ $index }}">
            {{ $item['question'] }}
            <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i>
          </a>
          <div id="faq-list-{{ $section->section_id }}-{{ $index }}" class="collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faq-{{ $section->section_id }} .faq-list">
            <p>{{ $item['answer'] }}</p>
          </div>
        </li>
        @endforeach
      </ul>
    </div>

  </div>
</section>

