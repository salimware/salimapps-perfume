<?php

namespace App\Helpers;

use DOMDocument;
use DOMElement;
use DOMXPath;

class HtmlSanitizer
{
    /**
     * Tags that are completely disallowed and stripped from the DOM.
     *
     * @var array<string>
     */
    protected static array $blockedTags = [
        'script', 'style', 'object', 'embed', 'applet', 'meta', 'link',
        'form', 'input', 'button', 'textarea', 'select', 'option',
        'frame', 'frameset', 'base', 'head', 'html', 'body'
    ];

    /**
     * Whitelist domains allowed inside <iframe> elements (e.g. YouTube, Vimeo, Google Maps).
     *
     * @var array<string>
     */
    protected static array $allowedIframeDomains = [
        'youtube.com',
        'www.youtube.com',
        'youtu.be',
        'player.vimeo.com',
        'vimeo.com',
        'google.com/maps',
        'maps.google.com',
    ];

    /**
     * Clean untrusted HTML string to prevent Stored XSS and layout breakage.
     *
     * @param string|null $html
     * @return string
     */
    public static function clean(?string $html): string
    {
        if (empty($html) || trim($html) === '') {
            return '';
        }

        // Fast preliminary strip of scripts, styles, and comments
        $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
        $html = preg_replace('#<style(.*?)>(.*?)</style>#is', '', $html);

        $dom = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);

        // Load HTML wrapped in div with explicit utf-8 encoding declaration
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // 1. Remove dangerous blocked tags
        foreach (self::$blockedTags as $tag) {
            $nodes = $xpath->query('//' . $tag);
            if ($nodes) {
                foreach ($nodes as $node) {
                    $node->parentNode?->removeChild($node);
                }
            }
        }

        // 2. Inspect all elements and remove dangerous attributes
        $allElements = $dom->getElementsByTagName('*');
        for ($i = $allElements->length - 1; $i >= 0; $i--) {
            $element = $allElements->item($i);
            if (!($element instanceof DOMElement)) {
                continue;
            }

            // If iframe, verify src domain
            if (strtolower($element->tagName) === 'iframe') {
                $src = strtolower($element->getAttribute('src'));
                $allowed = false;
                foreach (self::$allowedIframeDomains as $domain) {
                    if (str_contains($src, $domain)) {
                        $allowed = true;
                        break;
                    }
                }
                if (!$allowed) {
                    $element->parentNode?->removeChild($element);
                    continue;
                }
            }

            // Loop attributes backwards to safely remove
            for ($a = $element->attributes->length - 1; $a >= 0; $a--) {
                $attr = $element->attributes->item($a);
                if (!$attr) {
                    continue;
                }

                $attrName = strtolower($attr->name);
                $attrValue = strtolower(trim($attr->value));

                // Strip on* event handlers (e.g. onload, onerror, onclick, onmouseover)
                if (str_starts_with($attrName, 'on')) {
                    $element->removeAttribute($attr->name);
                    continue;
                }

                // Strip javascript: or vbscript: or data:text/html URI schemes
                if (in_array($attrName, ['href', 'src', 'action', 'data', 'formaction'])) {
                    if (
                        str_starts_with($attrValue, 'javascript:') ||
                        str_starts_with($attrValue, 'vbscript:') ||
                        str_starts_with($attrValue, 'data:text/html') ||
                        str_starts_with($attrValue, 'data:application')
                    ) {
                        $element->removeAttribute($attr->name);
                        continue;
                    }
                }

                // Strip dangerous css expressions or behavior in style attributes
                if ($attrName === 'style') {
                    if (
                        str_contains($attrValue, 'expression(') ||
                        str_contains($attrValue, 'javascript:') ||
                        str_contains($attrValue, 'behavior:') ||
                        str_contains($attrValue, 'position: fixed') ||
                        str_contains($attrValue, 'position:fixed')
                    ) {
                        $element->removeAttribute($attr->name);
                        continue;
                    }
                }
            }
        }

        // Extract clean HTML from inner wrapper div
        $wrapper = $dom->getElementsByTagName('div')->item(0);
        if (!$wrapper) {
            return '';
        }

        $cleanHtml = '';
        foreach ($wrapper->childNodes as $child) {
            $cleanHtml .= $dom->saveHTML($child);
        }

        return trim($cleanHtml);
    }
}

