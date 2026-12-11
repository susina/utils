Latte Extension
===============

.. _StringUtils: classes/Susina-Utils-StringUtils.
.. _toKebabCase: classes/Susina-Utils-StringUtils.html#method_toKebabCase
.. _toSnakeCase: classes/Susina-Utils-StringUtils.html#method_toSnakeCase
.. _toStudlyCase: classes/Susina-Utils-StringUtils.html#method_toStudlyCase
.. _toCamelCase: classes/Susina-Utils-StringUtils.html#method_toCamelCase
.. _toPascalCase: classes/Susina-Utils-StringUtils.html#method_toPascalCase
.. _ensureStart: classes/Susina-Utils-StringUtils.html#method_ensureStart
.. _ensureEnd: classes/Susina-Utils-StringUtils.html#method_ensureEnd
.. _collapseSpaces: classes/Susina-Utils-StringUtils.html#method_collapseSpaces
.. _pluralize: classes/Susina-Utils-StringUtils.html#method_pluralize
.. _singularize: classes/Susina-Utils-StringUtils.html#method_singularize  


``LatteExtension`` class is an extension for `Latte <https://latte.nette.org/>`_ template engine providing 
custom filters that can be used within Latte templates.
The filters exposed by this extension are wrappers for the StringUtils_ functions:

- ``kebab``: toKebabCase_ method
- ``snake``: toSnakeCase_ method
- ``studly``: toStudlyCase_ method
- ``camel``: toCamelCase_ method
- ``pascal``: toPascalCase_ method
- ``ensureStart``: ensureStart_ method
- ``ensureEnd``: ensureEnd_ method
- ``collapseSpaces``: collapseSpaces_ method
- ``pluralize``: pluralize_ method
- ``singularize``: singularize_ method

Basic Usage
-----------

To use the LatteExtension, you need to register it with your Latte environment

.. code:: php
    use Latte\Engine;
    use Susina\Utils\TemplateEngine\LatteExtension;

    $latte = new Engine();
    $latte->addExtension(new LatteExtension());

    $output = $latte->renderToString('/my/absolute/path/to/example.html.latte', ['name' => 'variable_name']);

The previous template ``example.html.latte`` could be something like the following:

.. code:: latte
    <p>
        If you're programming in Pascal, 
        you could usually prefer the <i>{ name }</i> variable 
        be written as <b>{ name|pascal }</b>, 
        which is called <i>Pascal case</i> or <i>Studly case</i>.
    </p>

and the resulted output is the following:

.. code:: html
    <p>
        If you're programming in Pascal, 
        you could usually prefer the <i>variable_name</i> variable 
        be written as <b>VariableName</b>, 
        which is called <i>Pascal case</i> or <i>Studly case</i>.
    </p>