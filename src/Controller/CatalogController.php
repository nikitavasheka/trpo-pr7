<?php
class CatalogController
{
    public function __construct(private Page $page, private Product $product) {}

    public function index(): void
    {
        View::render('catalog', ['title' => 'Каталог', 'shop' => $this->page->load(), 'items' => $this->product->all()]);
    }
}
