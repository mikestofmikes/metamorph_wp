<?php
try { ?>
<section class="mb-16 ">
<div class="grid grid-cols-1 md:grid-cols-<?php echo get_fields(md_columns);?> lg:grid-cols-<?php get_field('lg_columns');?> gap-8 " >
    <!-- <InnerBlocks /> -->
</div>
</section>
<?php 
} catch (Throwable $e) {
    echo 'ACF Block Error: ' . $e->getMessage();
    error_log('ACF Block Error: ' . $e->getMessage());
}
?>