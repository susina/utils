<?php

declare(strict_types=1);

/*
 * Copyright (c) Cristiano Cinotti
 *
 * This file is part of susina/utils package, released under the MIT license.
 * For the full copyright and license information, please view the LICENSE file distributed
 * with this source code.
 */

namespace Susina\Utils\TemplateEngine;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class TwigExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('kebab', 'Susina\Utils\StringUtils::toKebabCase'),
            new TwigFilter('snake', 'Susina\Utils\StringUtils::toSnakeCase'),
            new TwigFilter('studly', 'Susina\Utils\StringUtils::toStudlyCase'),
            new TwigFilter('pascal', 'Susina\Utils\StringUtils::toPascalCase'),
            new TwigFilter('camel', 'Susina\Utils\StringUtils::toCamelCase'),
            new TwigFilter('collapseSpaces', 'Susina\Utils\StringUtils::collapseSpaces'),
            new TwigFilter('ensureStart', 'Susina\Utils\StringUtils::ensureStart'),
            new TwigFilter('ensureEnd', 'Susina\Utils\StringUtils::ensureEnd'),
            new TwigFilter('pluralize', 'Susina\Utils\StringUtils::pluralize'),
            new TwigFilter('singularize', 'Susina\Utils\StringUtils::singularize'),
        ];
    }
}
