<?php get_header(); ?>
<div class="flex flex-col h-screen">
  <div class="max-w-screen-xxl m-auto py-16 flex-grow">
    <h1
      style="font-family: abril-fatface"
      class="text-center text-white text-5xl font-semibold"
    >
    <?php the_title(); ?>
    </h1>
    <div class="flex justify-center">
      <div
        style="font-family: nexa; bg-[#131313]/50"
        class="text-white p-6 mx-2 mt-12 max-w-3xl"
      >
        <p class="text-xl" style="font-family: nexa-light">
          Are you hosting an event for 50, 100, 200, 300, or even more people? <br /> <br />
          Would you like to offer a different beverage option for your event? <br /> <br />
          With our juice and slushie machines, we can help you add an exotic and unique touch to your event! <br /> <br />
          Don't hesitate to contact us for a customized quote! <br /> <br />
        </p>
      </div>
    </div>
    <main class="max-w-screen-xl">
      <div class="py-20">
        <img class="rounded-xl" src="<?php echo get_theme_file_uri('/src/assets/images/services.png'); ?>" />
      </div>
    </main>
  </div>
<?php get_footer(); ?>
</div>
