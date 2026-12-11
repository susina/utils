Getting Started
===============

.. _StringUtils: classes/Susina-Utils-StringUtils.html
.. _SimpleInflector: classes/Susina-Utils-Inflector-SimpleInflector.html
.. _File: classes/Susina-Utils-File.html
.. _LatteExtension: classes/Susina-Utils-TemplateEngine-LatteExtension.html
.. _TwigExtension: classes/Susina-Utils-TemplateEngine-TwigExtension.html


Install the library via `composer <http://getcomposer.org>`_:

.. code:: bash
    composer require susina/utils


and you're ready to go!

The library provides five classes: `StringUtils`_ , `File`_ , `SimpleInflector`_ , `LatteExtension`_ and `TwigExtension`_. 
The first one is a utility class for string manipulation, the second one is a utility class for file handling, 
the third one is an implementation of a simple English inflector, and the last two are template engine extensions.  

Let's explore them in detail.

.. toctree::
   :maxdepth: 2

   string_utils
   file
   simple_inflector
   latte_extension
   twig_extension