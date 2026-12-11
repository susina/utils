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

use Latte\Extension;
use Susina\Utils\StringUtils;

class LatteExtension extends Extension
{
    public function getFilters(): array
    {
        return [
            'kebab' => StringUtils::toKebabCase(...),
            'snake' => StringUtils::toSnakeCase(...),
            'studly' => StringUtils::toStudlyCase(...),
            'pascal' => StringUtils::toPascalCase(...),
            'camel' => StringUtils::toCamelCase(...),
            'collapseSpaces' => StringUtils::collapseSpaces(...),
            'ensureStart' => StringUtils::ensureStart(...),
            'ensureEnd' => StringUtils::ensureEnd(...),
            'pluralize' => StringUtils::pluralize(...),
            'singularize' => StringUtils::singularize(...),
        ];
    }
}
