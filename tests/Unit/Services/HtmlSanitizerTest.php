<?php

use App\Services\HtmlSanitizer;

beforeEach(function () {
    $this->sanitizer = new HtmlSanitizer;
});

describe('HtmlSanitizer', function () {
    describe('allows safe formatting', function () {
        it('preserves basic formatting tags', function () {
            $html = '<p><b>Жирный</b> и <i>курсив</i> вопрос</p>';

            $result = $this->sanitizer->sanitize($html);

            expect($result)->toContain('<b>Жирный</b>')
                ->and($result)->toContain('<i>курсив</i>');
        });

        it('preserves lists and headings', function () {
            $html = '<h2>Заголовок</h2><ul><li>Пункт</li></ul>';

            $result = $this->sanitizer->sanitize($html);

            expect($result)->toContain('<h2>')
                ->and($result)->toContain('<li>Пункт</li>');
        });

        it('preserves plain text and unicode', function () {
            expect($this->sanitizer->sanitize('Test question'))->toBe('Test question');
            expect($this->sanitizer->sanitize('Café résumé 日本語'))->toBe('Café résumé 日本語');
        });
    });

    describe('strips unsafe content', function () {
        it('removes script tags', function () {
            $result = $this->sanitizer->sanitize('<script>alert(1)</script><strong>текст</strong>');

            expect($result)->not->toContain('<script')
                ->and($result)->toContain('<strong>текст</strong>');
        });

        it('removes event handler attributes', function () {
            $result = $this->sanitizer->sanitize('<a href="https://example.com" onclick="alert(1)">link</a>');

            expect($result)->toContain('href="https://example.com"')
                ->and($result)->not->toContain('onclick');
        });

        it('removes javascript: urls', function () {
            $result = $this->sanitizer->sanitize('<a href="javascript:evil()">bad</a>');

            expect($result)->toBe('<a>bad</a>');
        });

        it('removes unsafe img attributes', function () {
            $result = $this->sanitizer->sanitize('<img src="javascript:alert(1)" onerror="alert(2)" alt="x">');

            expect($result)->not->toContain('javascript:')
                ->and($result)->not->toContain('onerror');
        });

        it('removes unknown tags but keeps text', function () {
            $result = $this->sanitizer->sanitize('<marquee>текст</marquee>');

            expect($result)->toContain('текст')
                ->and($result)->not->toContain('marquee');
        });

        it('strips style attributes', function () {
            $result = $this->sanitizer->sanitize('<p style="color:red">текст</p>');

            expect($result)->not->toContain('style=');
        });
    });

    describe('keeps safe links', function () {
        it('keeps https links', function () {
            expect($this->sanitizer->sanitize('<a href="https://example.com">x</a>'))
                ->toContain('href="https://example.com"');
        });

        it('keeps mailto and anchors', function () {
            expect($this->sanitizer->sanitize('<a href="mailto:a@b.c">x</a>'))
                ->toContain('href="mailto:a@b.c"');
            expect($this->sanitizer->sanitize('<a href="#anchor">x</a>'))
                ->toContain('href="#anchor"');
        });

        it('keeps relative urls', function () {
            expect($this->sanitizer->sanitize('<a href="/path/to/page">x</a>'))
                ->toContain('href="/path/to/page"');
        });
    });

    describe('edge cases', function () {
        it('returns empty input unchanged', function () {
            expect($this->sanitizer->sanitize(''))->toBe('');
            expect($this->sanitizer->sanitize('   '))->toBe('   ');
        });
    });
});
