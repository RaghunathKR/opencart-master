<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/view/template/common/footer.twig */
class __TwigTemplate_024ce86153d1d85932de0b14c1fa2c9f extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<footer id=\"footer\">";
        yield ($context["text_footer"] ?? null);
        yield "<br/>";
        yield ($context["text_version"] ?? null);
        yield "</footer></div>
<script type=\"text/javascript\" src=\"";
        // line 2
        yield ($context["jquery"] ?? null);
        yield "\"></script>
<script type=\"text/javascript\" src=\"";
        // line 3
        yield ($context["bootstrap"] ?? null);
        yield "\"></script>
<script type=\"text/javascript\" src=\"view/javascript/common.js\"></script>
";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["scripts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 6
            yield "  <script type=\"text/javascript\" src=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["script"], "href", [], "any", false, false, false, 6);
            yield "\"></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['script'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 8
        yield "<script type=\"module\" src=\"../assets/webcomponent/webcomponent.js\"></script>
</body></html>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/view/template/common/footer.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  71 => 8,  62 => 6,  58 => 5,  53 => 3,  49 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<footer id=\"footer\">{{ text_footer }}<br/>{{ text_version }}</footer></div>
<script type=\"text/javascript\" src=\"{{ jquery }}\"></script>
<script type=\"text/javascript\" src=\"{{ bootstrap }}\"></script>
<script type=\"text/javascript\" src=\"view/javascript/common.js\"></script>
{% for script in scripts %}
  <script type=\"text/javascript\" src=\"{{ script.href }}\"></script>
{% endfor %}
<script type=\"module\" src=\"../assets/webcomponent/webcomponent.js\"></script>
</body></html>
", "admin/view/template/common/footer.twig", "C:\\xampp\\htdocs\\opencartMaster\\admin\\view\\template\\common\\footer.twig");
    }
}
