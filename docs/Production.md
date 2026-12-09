# Production

For production some settings must be added to `web/sites/default/settings.local.php`:

``` php
// settings.local.php
$databases['default']['default'] = [
  'database' => 'ai-screening',
  'username' => 'ai-screening',
  'password' => '',
  'prefix' => '',
  'host' => 'host.docker.internal',
  'port' => '',
  'isolation_level' => 'READ COMMITTED',
  'driver' => 'mysql',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
];

/**
 * * Set trusted host pattern.
 */
$settings['trusted_host_patterns'][] = '^ai-screening\.example\.com$';
```

## OpenID Connect

``` php
// settings.local.php
$config['openid_connect.client.generic']['settings']['client_id'] = ''; // Get this from your IdP provider
$config['openid_connect.client.generic']['settings']['client_secret'] = ''; // Get this from your IdP provider
$config['openid_connect.client.generic']['settings']['authorization_endpoint'] = ''; // Get this from your OpenID Connect Discovery endpoint
$config['openid_connect.client.generic']['settings']['token_endpoint'] = ''; // Get this from your OpenID Connect Discovery endpoint
$config['openid_connect.client.generic']['settings']['end_session_endpoint'] = ''; // Get this from your OpenID Connect Discovery endpoint

$config['openid_connect.settings']['role_mappings']['administrator'] = ['Administrator']; // Check these with your IdP provider
$config['openid_connect.settings']['role_mappings']['editor'] = ['Redaktoer']; // Check these with your IdP provider
$config['openid_connect.settings']['role_mappings']['question_editor'] = ['@todo we need a new group!']; // Check these with your IdP provider

// Custom label on log in button.
$settings['locale_custom_strings_en'][''] = [
  'Log in with @client_title' => 'Employee sign-in',
];

$settings['locale_custom_strings_da'][''] = [
  'Log in with @client_title' => 'Medarbejderlogin',
];
```

## ITK Feedback

The [ITK Feedback Client module](https://github.com/itk-dev/itk-feedback-client) is available and can be installed if
needed (it has been added to `$settings['config_exclude_modules']` and is thus ignored by config import and export):

``` shell
drush pm:install itk_feedback_client
```

Define [client configuration](https://github.com/itk-dev/itk-feedback-client#configuration) in `.env.local`, cf.
<https://github.com/itk-dev/itk-feedback-client#configuration>.
