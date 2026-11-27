<?php get_header(); ?>
<div class="flex flex-col h-screen">
  <div class="max-w-screen-xxl m-auto py-16 flex-grow">
    <h1
      style="font-family: abril-fatface"
      class="text-center text-white text-5xl font-semibold"
    >
      <?php the_title(); ?>
    </h1>
    <div class="flex flex-col lg:flex-row">
      <aside class="pt-14">
        <img src="<?php echo get_theme_file_uri('/src/assets/images/gold-logo.png'); ?>" class="m-auto" width="300"/>
        <img src="<?php echo get_theme_file_uri('/src/assets/images/pulpes.png'); ?>" class="mt-24" width="700"/>
      </aside>
      <main
        style="font-family: nexa-light"
        class="text-white p-6 mx-2 mt-12 bg-[#131313]/50 shrink-[8]"
      >
        <div class="flex flex-col lg:flex-row lg:gap-14">
          <div class="lg:flex-1">
            <h2
              class="text-[#EFC897] font-extrabold text-3xl bg-[#D9D9D9]/30 pl-12 pt-2"
            >
              MISSION
            </h2>
            <div class="ml-12 mt-12 border-t-[1px] border-white max-w-76 hidden lg:block"></div>
            <p class="mb-12 pt-8 pl-12">
            To provide our customers with the best 100% natural products made from the highest 
            quality tropical fruits, while supporting the production of farmers in the Tequendama 
            region of Colombia.
            </p>
          </div>
          <div class="lg:flex-1">
            <h2
              class="text-[#EFC897] font-extrabold text-3xl bg-[#D9D9D9]/30 pl-12 pt-2"
            >
              VISION
            </h2>
            <div class="ml-12 mt-12 border-t-[1px] border-white max-w-76 hidden lg:block"></div>
            <p class="mb-12 pt-8 pl-12">
              We want to share with the world the richness of Colombia's tropical fruits.
            </p>
          </div>
        </div>
        <div>
          <h2
            class="text-[#EFC897] font-extrabold text-3xl bg-[#D9D9D9]/30 pl-12 pt-2 max-w-96"
          >
            OUR HISTORY
          </h2>  
            <div class="mb-12 pt-8 pl-12 lg:columns-2 columns-1">
              The story of this project spans over 30 years and encompasses three generations of the same 
              Colombian entrepreneurial family. Inspired by Colombia's potential and natural wealth, 
              and after several years of work marked by global events, the chapter that today takes the form of 
              Aumarú – fruit pulp – began in early 2023 in Lyon, France.
              <br/>
              <br/>
              From its valleys and mountains to its vast plains, Colombia boasts one of the greatest 
              varieties of fruit in the world. Our dream has been to share this natural bounty with 
              the world by offering a 100% natural range of fruit pulps, with no added sugar, to provide 
              our customers with an authentic Colombian culinary
              <br/>
              <br/>
              Our exotic fruits, including soursop, curuba, feijoa, guava, lulo, passion fruit, Andean blackberry, 
              and tamarillo, will allow you to bring a new range of flavors and aromas to your cocktails, ice creams, 
              jams, fruit pastes, sauces, desserts, and much more!
              <br/>
              <br/>
              Since 2023, we have been introducing the true natural bounty of Colombia to professionals 
              and individuals alike in various bars, restaurants, and ice cream parlors in Lyon, 
              Marseille, Paris, and beyond.
            </div>
        </div>
      </main>
    </div>
  </div>
<?php get_footer(); ?>
</div>

