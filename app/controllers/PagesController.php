<?php
class PagesController
{
    private string $siteTitle = "Siam Akter Mim - Portfolio";
    private array $nav = [
        'home' => 'Home',
        'about' => 'About',
        'resume' => 'Resume',
        'skills' => 'Skills',
        'projects' => 'Projects',
        'contact' => 'Contact',
    ];

    public function render(string $viewName): string
    {
        ob_start();
        $title = $this->siteTitle;
        $nav = $this->nav;
        $active = $viewName;
        $contentView = __DIR__ . '/../views/pages/' . $viewName . '.php';
        $header = __DIR__ . '/../views/templates/header.php';
        $footer = __DIR__ . '/../views/templates/footer.php';

        if (!file_exists($contentView)) {
            $contentView = __DIR__ . '/../views/pages/home.php';
        }

        include $header;
        include $contentView;
        include $footer;

        return ob_get_clean();
    }
}
