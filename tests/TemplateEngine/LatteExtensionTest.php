<?php

declare(strict_types=1);

/*
 * Copyright (c) Cristiano Cinotti
 *
 * This file is part of susina/utils package, released under the MIT license.
 * For the full copyright and license information, please view the LICENSE file distributed
 * with this source code.
 */

namespace Susina\Utils\Tests\TemplateEngine;

use Latte\Engine;
use org\bovigo\vfs\vfsStream;
use Susina\Utils\TemplateEngine\LatteExtension;
use Susina\Utils\Tests\VfsTestCase;

class LatteExtensionTest extends VfsTestCase
{
    private Engine $latte;
    private LatteExtension $extension;

    public function setUp(): void
    {
        $cacheDir = vfsStream::newDirectory('cache')->at($this->root);
        $this->extension = new LatteExtension();

        $this->latte = new Engine();
        $this->latte->setCacheDirectory($cacheDir->url());
        $this->latte->addExtension($this->extension);
    }

    public function testGetFilters(): void
    {
        $filters = $this->extension->getFilters();

        $this->assertArrayHasKey('kebab', $filters);
        $this->assertArrayHasKey('snake', $filters);
        $this->assertArrayHasKey('studly', $filters);
        $this->assertArrayHasKey('camel', $filters);
        $this->assertArrayHasKey('collapseSpaces', $filters);
        $this->assertArrayHasKey('ensureStart', $filters);
        $this->assertArrayHasKey('ensureEnd', $filters);
        $this->assertArrayHasKey('pluralize', $filters);
        $this->assertArrayHasKey('singularize', $filters);
    }

    public function testKebabFilter(): void
    {
        $template = $this->createFile('template_kebab.latte', 'Kebab case: {$text|kebab}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'Hello World']);

        $this->assertSame('Kebab case: hello-world.', $result);
    }

    public function testSnakeFilter(): void
    {
        $template = $this->createFile('template_snake.latte', 'Snake case: {$text|snake}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'Hello World']);

        $this->assertSame('Snake case: hello_world.', $result);
    }

    public function testStudlyFilter(): void
    {
        $template = $this->createFile('template_studly.latte', 'Studly case: {$text|studly}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'hello world']);

        $this->assertSame('Studly case: HelloWorld.', $result);
    }

    public function testCamelFilter(): void
    {
        $template = $this->createFile('template_camel.latte', 'Camel case: {$text|camel}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'hello world']);

        $this->assertSame('Camel case: helloWorld.', $result);
    }

    public function testPascalFilter(): void
    {
        $template = $this->createFile('template_pascal.latte', 'Pascal case: {$text|pascal}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'hello world']);

        $this->assertSame('Pascal case: HelloWorld.', $result);
    }

    public function testCollapseSpacesFilter(): void
    {
        $template = $this->createFile('template_collapse.latte', 'Collapsed: {$text|collapseSpaces}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'Hello   World   !']);

        $this->assertSame('Collapsed: Hello World !.', $result);
    }

    public function testEnsureStartFilter(): void
    {
        $template = $this->createFile('template_start.latte', 'Ensured start: {$text|ensureStart:"Hello"}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'World']);

        $this->assertSame('Ensured start: HelloWorld.', $result);
    }

    public function testEnsureEndFilter(): void
    {
        $template = $this->createFile('template_end.latte', 'Ensured end: {$text|ensureEnd:"!"}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'Hello World']);

        $this->assertSame('Ensured end: Hello World!.', $result);
    }

    public function testPluralizeFilter(): void
    {
        $template = $this->createFile('template_pluralize.latte', 'Pluralized: {$text|pluralize}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'cat']);

        $this->assertSame('Pluralized: cats.', $result);
    }

    public function testSingularizeFilter(): void
    {
        $template = $this->createFile('template_singularize.latte', 'Singularized: {$text|singularize}.');
        $result = $this->latte->renderToString($template->url(), ['text' => 'cats']);

        $this->assertSame('Singularized: cat.', $result);
    }
}
