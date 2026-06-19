    <!-- Header Section  shadow-lg -->
    <header class="h-screen">
		<?php if(is_front_page()): ?>
        <div class="mx-auto px-6 py-8 relative top-0 right-0 left-0">
                <canvas id="starfield" class="absolute top-0 right-0 left-0"></canvas>
                <div class="text-center fade-in  absolute right-0 left-0 top-[30vh] ">
                    <div class=" text-gray-900 mb-4  text-center  mx-auto sm:w-[320px] md:w-[800px] max-w-[800px] relative left-0 right-0">
                        <h1><img src="<?php echo get_template_directory_uri(); ?>/img/metamorphwht.svg" alt="Metamorph digital" class="sm:w-[320px] md:w-[800px]  mx-auto  "></h1>
                        <div class="absolute -top-16  md:top-0 -right-24 sm:-right-18 md:right-3 -rotate-12 z-10 scale-[25%] md:scale-75 " id="butterfly"></div>
                        <p class="text-xl text-white mb-6 ">
                            We deliver exceptional digital solutions that drive growth <br/>and transform businesses across industries
                        </p>
                        <div class="scroll-downs">
                            <div class="mousey">
                                <div class="scroller"></div>
                            </div>
                        </div> 
                    </div> 
                    
                </div>
        </div>
		<?php endif ?>
    </header>