# Views

Every page uses the shared shell from `partials/`, so new screens stay
consistent and responsive without copying layout code.

## Adding a page

```php
<?php
$activeNav = 'home'; // highlighted item: home | recipes
require __DIR__ . '/partials/layout-start.html.php';
?>

<header class="page-head">
    <div>
        <p class="page-eyebrow">Section name</p>
        <h1 class="page-title">Page title</h1>
        <p class="page-sub">One short sentence about this screen.</p>
    </div>
</header>

<!-- Build the page from the components in public/css/style.css -->

<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
```

The controller sets `$pageTitle`. `layout-start.html.php` renders the
document head, full-width top bar and desktop sidebar;
`layout-end.html.php` closes the page and adds the mobile bottom navigation.

## Components

- Layout: `.page-head`, `.page-eyebrow`, `.page-title`, `.page-sub`, `.split`
- Content: `.card`, `.stats`, `.tabs`, `.table`, `.tile`, `.hero-card`,
  `.steps`, `.notice`, `.meta-list`, `.field`
- Controls: `.btn`, `.badge`, `.pill`, `.toggle`, `.icon-btn`, `.input`,
  `.select`
- Media: `.media` placeholders are for dish photos only, never ingredients.

## Responsive behaviour

The shell is responsive automatically:

- below 960px the sidebar becomes a fixed bottom bar and two-column layouts
  stack;
- below 720px page headers stack, the recipe grids collapse to one column and
  `.table--pantry` / `.table--ingredients` rows become cards;
- other `.table` instances scroll horizontally inside their card.

Nothing extra is required in a new view unless it contains a table that
should use the card layout on phones, in which case add `table--pantry` or
`table--ingredients`.
