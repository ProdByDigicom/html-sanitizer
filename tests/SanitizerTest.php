<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 project.
 *
 * It is free software; you can redistribute it and/or modify it under the terms
 * of the MIT License (MIT). For the full copyright and license information,
 * please read the LICENSE file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

namespace TYPO3\HtmlSanitizer\Tests;

use DOMDocument;
use DOMNode;
use PHPUnit\Framework\TestCase;
use TYPO3\HtmlSanitizer\Sanitizer;
use TYPO3\HtmlSanitizer\Visitor\AbstractVisitor;

class SanitizerTest extends TestCase
{
    /**
     * @test
     */
    public function nodeFromForeignDocumentCanReplaceNode(): void
    {
        $sanitizer = new Sanitizer(new class extends AbstractVisitor {
            public function enterNode(DOMNode $node): ?DOMNode
            {
                if ($node->nodeName !== 'b') {
                    return $node;
                }

                $document = new DOMDocument('1.0', 'UTF-8');
                $replacement = $document->createElement('strong', $node->textContent);
                return $replacement;
            }
        });

        self::assertSame(
            '<p>before <strong>bold</strong> after</p>',
            $sanitizer->sanitize('<p>before <b>bold</b> after</p>')
        );
    }
}
