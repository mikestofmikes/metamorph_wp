<section class="mb-3" style="border:1px; min-h-[100px]">
    <h2 class="text-white text-5xl mb-5 ml-3 font-light">Work</h2>
    <?php if ( have_rows( 'portfolio' ) ) : ?>
    <div class=" md:grid grid-cols-1 md:grid-cols-<?php echo get_field('md_columns'); ?> lg:grid-cols-<?php echo get_field('lg_columns'); ?> gap-8 portfolio">
        <?php while( have_rows('portfolio') ): the_row(); ?>
        <div class="bg-white shadow-md hover:shadow-lg my-3 lg:my-0 transition-shadow border border-gray-100 align-top inline-block box-tag overflow-hidden" style="background-image: url(<?php echo(get_sub_field('screenshot')['url']); ?>); background-size: cover;">
            <img src="<?php echo(get_sub_field('logo')['url']); ?>" alt="<?php echo(get_sub_field('logo')['title']); ?>" class='w-full'>     
        </div>
        <?php endwhile; ?>
        <?php else : ?>
            <p>Please add items in the block editor.</p>
        <?php endif; ?>
    </div>
    
</section>