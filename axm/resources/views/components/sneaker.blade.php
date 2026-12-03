@props(['color' => '#e10600', 'dark' => '#111111'])
{{-- Dibujo propio y genérico de una zapatilla (SVG), coloreado con el acento del producto --}}
<svg viewBox="0 0 400 210" role="img" aria-label="Zapatilla" xmlns="http://www.w3.org/2000/svg">
  <ellipse cx="200" cy="190" rx="165" ry="9" fill="#000" opacity=".12"/>
  <path d="M28 150 C28 128 40 118 62 114 L112 104 C128 80 146 62 170 58 L196 82 C226 96 262 98 300 112 C350 128 378 138 378 160 L378 168 C378 176 372 180 364 180 L44 180 C34 180 28 174 28 166 Z" fill="{{ $color }}"/>
  <path d="M28 160 L378 160 L378 170 C378 178 372 182 364 182 L44 182 C34 182 28 176 28 168 Z" fill="#f5f5f5"/>
  <path d="M28 168 L378 168 L378 172 C378 178 372 182 364 182 L44 182 C34 182 28 178 28 172 Z" fill="{{ $dark }}" opacity=".85"/>
  <path d="M112 104 C128 80 146 62 170 58 L180 70 C160 74 146 90 136 108 Z" fill="{{ $dark }}" opacity=".85"/>
  <path d="M200 90 L214 100 M214 82 L228 92 M228 74 L242 84" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".9"/>
  <path d="M300 112 C330 120 352 128 366 140" stroke="{{ $dark }}" stroke-width="5" fill="none" opacity=".5"/>
  <path d="M70 136 L120 128" stroke="#fff" stroke-width="6" stroke-linecap="round" opacity=".85"/>
</svg>
