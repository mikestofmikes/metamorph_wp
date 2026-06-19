
<section class="mb-16 " style="border:1px;">
   <?php
    /**
     * Block Template: Repeater Example
     * 
     * @param array $block The block settings and attributes.
     */

    // Check if the repeater field has rows of data
    
    if ( have_rows( 'about' ) ) : ?>
        <div class="grid grid-cols-1 md:grid-cols-<?php echo get_field('md_columns'); ?> lg:grid-cols-<?php echo get_field('lg_columns'); ?> gap-8 " >
        <?php while( have_rows('about') ): the_row(); 
            $title = get_sub_field('title');
            ?>
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow p-8 border border-gray-100 align-top inline-block box-tag">
                <h3 class="text-center text-2xl font-bold mb-6 text-[#771821]"><?php echo esc_html($title); ?></h3>
                <?php echo get_sub_field('content'); ?>
            </div>
        <?php endwhile; ?>
        </div>

    <?php else : ?>
        <p>Please add items in the block editor.</p>
    <?php endif; ?>
</section>