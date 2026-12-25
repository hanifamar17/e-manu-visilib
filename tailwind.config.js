/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php'],
  theme: {
    extend: {
      colors: {
        paper: 'var(--paper)', ink: 'var(--ink)', soft: 'var(--ink-soft)',
        faint: 'var(--ink-faint)', line: 'var(--line)', accent: 'var(--accent)', tint: 'var(--tint)',
      },
      fontFamily: {
        sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
      },
    },
  },
  plugins: [],
};
