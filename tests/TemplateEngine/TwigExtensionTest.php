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

use Susina\Utils\TemplateEngine\TwigExtension;
use Susina\Utils\Tests\VfsTestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TwigExtensionTest extends VfsTestCase
{
    private Environment $twig;
    private TwigExtension $extension;

    public function setUp(): void
    {
        $this->extension = new TwigExtension();

        $loader = new FilesystemLoader($this->root->url());
        $this->twig = new Environment($loader);
        $this->twig->addExtension($this->extension);
    }

    public function testGetFilters(): void
    {
        $expected = [
            'kebab',
            'snake',
            'studly',
            'pascal',
            'camel',
            'collapseSpaces',
            'ensureStart',
            'ensureEnd',
            'pluralize',
            'singularize',
        ];

        $actual = [];
        $filters = $this->extension->getFilters();

        foreach ($filters as $filter) {
            $this->assertInstanceOf('Twig\TwigFilter', $filter);
            $actual[] = $filter->getName();
        }
        $this->assertNotEmpty($actual);
        $this->assertSame($expected, $actual);
    }

    public function testKebabFilter(): void
    {
        $template = $this->createFile('template_kebab.twig', 'Kebab case: {{ text|kebab }}.');
        $result = $this->twig->render('template_kebab.twig', ['text' => 'Hello World']);

        $this->assertSame('Kebab case: hello-world.', $result);
    }

    public function testSnakeFilter(): void
    {
        $template = $this->createFile('template_snake.twig', 'Snake case: {{ text|snake }}.');
        $result = $this->twig->render('template_snake.twig', ['text' => 'Hello World']);

        $this->assertSame('Snake case: hello_world.', $result);
    }

    public function testStudlyFilter(): void
    {
        $template = $this->createFile('template_studly.twig', 'Studly case: {{ text|studly }}.');
        $result = $this->twig->render('template_studly.twig', ['text' => 'hello world']);

        $this->assertSame('Studly case: HelloWorld.', $result);
    }

    public function testCamelFilter(): void
    {
        $template = $this->createFile('template_camel.twig', 'Camel case: {{ text|camel }}.');
        $result = $this->twig->render('template_camel.twig', ['text' => 'hello world']);

        $this->assertSame('Camel case: helloWorld.', $result);
    }

    public function testPascalFilter(): void
    {
        $template = $this->createFile('template_pascal.twig', 'Pascal case: {{ text|pascal }}.');
        $result = $this->twig->render('template_pascal.twig', ['text' => 'hello world']);

        $this->assertSame('Pascal case: HelloWorld.', $result);
    }

    public function testCollapseSpacesFilter(): void
    {
        $template = $this->createFile('template_collapse_spaces.twig', 'Collapsed spaces: {{ text|collapseSpaces }}.');
        $result = $this->twig->render('template_collapse_spaces.twig', ['text' => 'Hello   World   !']);

        $this->assertSame('Collapsed spaces: Hello World !.', $result);
    }

    public function testEnsureStartFilter(): void
    {
        $template = $this->createFile('template_ensure_start.twig', 'Ensure start: {{ text|ensureStart("/") }}.');
        $result = $this->twig->render('template_ensure_start.twig', ['text' => 'path/without/trailing']);

        $this->assertSame('Ensure start: /path/without/trailing.', $result);
    }

    public function testEnsureEndFilter(): void
    {
        $template = $this->createFile('template_ensure_end.twig', 'Ensure end: {{ text|ensureEnd("/") }}.');
        $result = $this->twig->render('template_ensure_end.twig', ['text' => 'path/without/trailing']);

        $this->assertSame('Ensure end: path/without/trailing/.', $result);
    }

    public function testPluralizeFilter(): void
    {
        $template = $this->createFile('template_pluralize.twig', 'Pluralized: {{ text|pluralize }}.');
        $result = $this->twig->render('template_pluralize.twig', ['text' => 'cat']);

        $this->assertSame('Pluralized: cats.', $result);
    }

    public function testSingularizeFilter(): void
    {
        $template = $this->createFile('template_singularize.twig', 'Singularized: {{ text|singularize }}.');
        $result = $this->twig->render('template_singularize.twig', ['text' => 'cats']);

        $this->assertSame('Singularized: cat.', $result);
    }
}
