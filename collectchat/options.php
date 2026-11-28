<div class="wrap">
  <img src="https://collect.chat/assets/images/ccdark.png" style="margin-bottom: 10px;" height="50"/>
  <div>
  <a class="add-new-h2" target="_blank" href="<?php echo esc_url("https://help.collect.chat/article/show/56885-add-to-wordpress"); ?>"><?php esc_html_e('Read instructions', 'collectchat'); ?></a>
  <a class="add-new-h2" target="_blank" href="<?php echo esc_url("https://www.youtube.com/watch?v=JhcqBT0W6VQ"); ?>"><?php esc_html_e('Watch tutorial', 'collectchat'); ?></a>
  </div>

  <hr />
  <div id="poststuff">
  <div id="post-body" class="metabox-holder columns-2">
    <div id="post-body-content">
      <div class="postbox">
        <div class="inside">
          <form name="dofollow" action="options.php" method="post">

            <?php
            settings_fields('collectchat-settings-group');
            $settings = get_option('collectchat-plugin-settings');
            if (!is_array($settings)) $settings = array();
            $script = (array_key_exists('script', $settings) ? $settings['script'] : '');
            $showOn = (array_key_exists('showOn', $settings) ? $settings['showOn'] : 'all');
            $allowed_html = array(
                'script' => array(),
            );
            ?>
            <div id="collectchat-instructions">
            <h3 class="cc-labels"><?php esc_html_e('Get started in 3 steps', 'collectchat'); ?></h3>
            <?php
            $userEmail = '';
            if (wp_get_current_user() instanceof WP_User) $userEmail = wp_get_current_user()->user_email;
            ?>
            <p><b>1.</b> <?php esc_html_e('If you are not an existing Collectchat user', 'collectchat'); ?><a href="<?php echo esc_url('https://dashboard.collect.chat/getstarted?user=' . rawurlencode($userEmail) . '&source=wordpress'); ?>" target="_blank" class="button button-primary" style="margin: auto 15px; background-color: #208a46; border-color: #208a46; text-shadow: none; box-shadow: none;"><?php esc_html_e('Create a free account', 'collectchat'); ?></a></p>

            <p><b>2.</b> <?php esc_html_e('Design your chatbot in the', 'collectchat'); ?> <a href="https://dashboard.collect.chat/" target="_blank"><?php esc_html_e('drag and drop dashboard', 'collectchat'); ?></a></p>

            <p><b>3.</b> <?php esc_html_e('Copy the code snippet from Dashboard > Share and paste it here', 'collectchat'); ?></p>
            </div>
            <h3 class="cc-labels" for="script"><?php esc_html_e('Chatbot snippet', 'collectchat'); ?></h3>

            <textarea id="collectchat-plugin-snippet" style="width:100%;" rows="5" cols="50" id="script" name="collectchat-plugin-settings[script]" <?php disabled(!current_user_can( 'unfiltered_html') ); ?>><?php echo wp_kses($script, $allowed_html); ?></textarea>

            <?php
            if(!current_user_can( 'unfiltered_html' )) {
              echo '<p style="color:#ffc107"><b>' . esc_html__('Note:', 'collectchat') . '</b> ' . esc_html__('You do not have permission to add or edit scripts. Please contact your administrator.', 'collectchat') . '</p>';
            }
            ?>

            <p>
              <h3><?php esc_html_e('Show this chatbot on', 'collectchat'); ?></h3>
              <input type="radio" name="collectchat-plugin-settings[showOn]" value="all" id="all" <?php checked('all', $showOn); ?> <?php disabled(!current_user_can( 'unfiltered_html') ); ?>> <label class="collectchat-plugin-label" for="all"><?php esc_html_e('Everywhere', 'collectchat'); ?> </label> 
              <input type="radio" name="collectchat-plugin-settings[showOn]" value="home" id="home" <?php checked('home', $showOn); ?> <?php disabled(!current_user_can( 'unfiltered_html') ); ?>> <label class="collectchat-plugin-label" for="home"><?php esc_html_e('Homepage only', 'collectchat'); ?> </label> 
              <input type="radio" name="collectchat-plugin-settings[showOn]" value="nothome" id="nothome" <?php checked('nothome', $showOn); ?> <?php disabled(!current_user_can( 'unfiltered_html') ); ?>> <label class="collectchat-plugin-label" for="nothome"><?php esc_html_e('Everywhere except home', 'collectchat'); ?> </label>
              <input type="radio" name="collectchat-plugin-settings[showOn]" value="none" id="none" <?php checked('none', $showOn); ?> <?php disabled(!current_user_can( 'unfiltered_html') ); ?>> <label class="collectchat-plugin-label" for="none"><?php esc_html_e('Nowhere', 'collectchat'); ?> </label>
            </p>

            <p class="submit">
              <input class="button button-primary" type="submit" name="Submit" value="<?php esc_attr_e('Save', 'collectchat'); ?>"  style="padding: 0px 30px;font-size:15px;background-color: #2c6ac3;border-color: #2c6ac3;" <?php disabled(!current_user_can( 'unfiltered_html') ); ?>/>
            </p>
            <p><b><?php esc_html_e('Note:', 'collectchat'); ?></b> <?php esc_html_e('You can add a different bot to a specific page or post from its edit screen.', 'collectchat'); ?> <a href="https://help.collect.chat/article/show/76319-in-wordpress-how-can-i-add-a-different-chatbot-for-a-different-page" target="_blank"><?php esc_html_e('Learn more', 'collectchat'); ?></a></p>

          </form>
        </div>
    </div>
    </div>

    <?php require_once (CC_PLUGIN_DIR . '/sidebar.php'); ?>
    </div>
  </div>
</div>


<style>
  .collectchat-plugin-label {
    vertical-align: initial;
    margin-right: 5px;
  }
</style>
<script>
  const snippetValue = document.getElementById("collectchat-plugin-snippet") && document.getElementById("collectchat-plugin-snippet").value
  if(snippetValue && snippetValue.indexOf('<script') !== -1) {
    document.getElementById("collectchat-instructions").style.display = "none";
  }
</script>
