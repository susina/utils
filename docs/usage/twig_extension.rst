Twig Extension
==============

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


``TwigExtension`` class is an extension for `Twig <https://twig.symfony.com/>`_ template engine providing 
custom filters that can be used within Twig templates.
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

To use the TwigExtension, you need to register it with your Twig environment

.. code:: php
    use Susina\Utils\TemplateEngine\TwigExtension;
    use Twig\Environment;
    use Twig\Loader\FilesystemLoader;

    $loader = new FilesystemLoader('/my/template/dir');
    $twig = new Environment($loader);
    $twig->addExtension(new TwigExtension());

    $output = $twig->render('example.html.twig', ['name' => 'variable_name']);

The previous template ``example.html.twig`` could be something like the following:

.. code:: twig
    <p>
        If you're programming in Pascal,
        you could usually prefer the <i>{{ name }}</i> variable 
        be written as <b>{{ name|pascal }}</b>, 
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