<?php

declare(strict_types=1);

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Sanitizes HTML fragments, keeping only a safe allowlist of tags and
 * attributes. Used for quiz question text that is later rendered as HTML
 * to participants via dangerouslySetInnerHTML.
 */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'a', 'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'code', 'pre', 'span', 'div', 'sub', 'sup', 'hr',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    private const ALLOWED_ATTRIBUTES = [
        'href', 'title', 'target', 'rel', 'src', 'alt', 'width', 'height',
    ];

    private const ALLOWED_URI_SCHEMES = ['http', 'https', 'mailto', 'tel'];

    public function sanitize(string $html): string
    {
        if (trim($html) === '') {
            return $html;
        }

        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $dom->getElementsByTagName('body')->item(0);
        if ($body === null) {
            return $html;
        }

        foreach (iterator_to_array($body->childNodes) as $child) {
            $this->cleanNode($child);
        }

        $result = '';
        foreach (iterator_to_array($body->childNodes) as $child) {
            $result .= $dom->saveHTML($child);
        }

        return $result;
    }

    private function cleanNode(DOMNode $node): void
    {
        if (! $node instanceof DOMElement) {
            return;
        }

        $tag = strtolower($node->tagName);

        if (! in_array($tag, self::ALLOWED_TAGS, true)) {
            $parent = $node->parentNode;
            if ($parent === null) {
                return;
            }
            $children = iterator_to_array($node->childNodes);
            foreach ($children as $child) {
                $parent->insertBefore($child, $node);
            }
            $parent->removeChild($node);
            foreach ($children as $child) {
                $this->cleanNode($child);
            }

            return;
        }

        foreach (iterator_to_array($node->attributes) as $attribute) {
            $name = strtolower($attribute->nodeName);
            if (! in_array($name, self::ALLOWED_ATTRIBUTES, true)) {
                $node->removeAttribute($attribute->nodeName);

                continue;
            }

            if (($name === 'href' || $name === 'src') && ! $this->isSafeUri((string) $attribute->nodeValue)) {
                $node->removeAttribute($attribute->nodeName);
            }

            if ($name === 'target' && ! in_array($attribute->nodeValue, ['_blank', '_self', '_top'], true)) {
                $node->removeAttribute('target');
            }
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            $this->cleanNode($child);
        }
    }

    private function isSafeUri(string $value): bool
    {
        $value = trim($value);

        if ($value === '' || str_starts_with($value, '#')) {
            return true;
        }

        if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $value, $matches) === 1) {
            return in_array(strtolower($matches[1]), self::ALLOWED_URI_SCHEMES, true);
        }

        return true;
    }
}
