# Team Showcase Plugin - Comprehensive Documentation

## Project Overview

The Team Showcase Plugin is a comprehensive WordPress plugin designed to manage and display team member information with advanced filtering capabilities, REST API integration, and modern Gutenberg block support. This plugin provides multiple ways to showcase team members with customizable layouts and interactive features.

## Table of Contents

1. [Features Implemented](#features-implemented)
2. [Plugin Architecture](#plugin-architecture)
3. [Installation & Setup](#installation--setup)
4. [Usage Guide](#usage-guide)
5. [API Documentation](#api-documentation)
6. [Shortcode Reference](#shortcode-reference)
7. [Gutenberg Blocks](#gutenberg-blocks)
8. [Department Tabs & Filtering](#department-tabs--filtering)
9. [Testing Procedures](#testing-procedures)
10. [Technical Implementation](#technical-implementation)
11. [Troubleshooting](#troubleshooting)

## Features Implemented

### Core Functionality
- ✅ Custom Post Type for Team Members
- ✅ Custom Meta Boxes for team member details
- ✅ Role and Department taxonomies
- ✅ Shortcode system for frontend display
- ✅ Advanced filtering capabilities
- ✅ Department tabs interface (replaces dropdown filters)
- ✅ REST API endpoints for team member data
- ✅ Gutenberg blocks for modern WordPress editing
- ✅ AJAX-powered filtering system
- ✅ Responsive grid layouts
- ✅ Social media integration

### Enhanced Features
- ✅ Department tab navigation with smooth animations
- ✅ Bio character limiting with "Read More" functionality
- ✅ Custom REST API namespace (2creative/v1)
- ✅ Error handling and validation
- ✅ Comprehensive debugging capabilities
- ✅ WordPress coding standards compliance

## Plugin Architecture

### File Structure
```
team-showcase-plugin/
├── team-showcase.php                 # Main plugin file
├── includes/
│   ├── class-activator.php          # Plugin activation handler
│   ├── class-post-type.php          # Team member post type
│   ├── class-meta-boxes.php         # Custom meta boxes
│   ├── class-shortcode.php          # Shortcode functionality
│   ├── class-filter.php             # AJAX filtering & department tabs
│   ├── class-rest-api.php           # Custom REST API endpoints
│   └── class-blocks.php             # Gutenberg blocks registration
├── assets/
│   ├── css/
│   │   ├── team-showcase-public.css # Public styling
│   │   ├── team-showcase-admin.css  # Admin styling
│   │   └── blocks-editor.css        # Block editor styling
│   └── js/
│       ├── team-showcase-filter.js  # AJAX filtering functionality
│       └── blocks.js                # Gutenberg blocks JavaScript
├── templates/                       # Template files (if needed)
└── languages/                       # Translation files
```

### Class Architecture
- **Team_Showcase**: Main plugin class
- **Team_Showcase_Post_Type**: Handles custom post type registration
- **Team_Showcase_Meta_Boxes**: Manages custom fields
- **Team_Showcase_Shortcode**: Processes shortcode rendering
- **Team_Showcase_Filter**: Handles AJAX filtering and department tabs
- **Team_Showcase_REST_API**: Custom API endpoints
- **Team_Showcase_Blocks**: Gutenberg block registration

## Installation & Setup

### Prerequisites
- WordPress 5.0 or higher
- PHP 7.4 or higher
- Modern web browser with JavaScript enabled

### Installation Steps
1. Upload plugin files to `/wp-content/plugins/team-showcase-plugin/`
2. Activate the plugin through WordPress admin
3. Navigate to **Team Members** in admin menu
4. Add your first team member with required information
5. Use shortcodes, blocks, or templates to display team members

### Initial Configuration
1. **Add Team Members**: Go to Team Members → Add New
2. **Set Roles & Departments**: Configure taxonomies during member creation
3. **Configure Display**: Use shortcodes or blocks in posts/pages
4. **Test Filtering**: Verify department tabs and AJAX functionality

## Usage Guide

### Adding Team Members

1. **Navigate to Team Members → Add New**
2. **Fill in Required Information**:
   - Member Name (Post Title)
   - Bio/Description (Content area)
   - Profile photo (Featured Image)

3. **Complete Meta Fields**:
   - Job Title
   - Email Address
   - Phone Number
   - Social Media Links (LinkedIn, Twitter, Facebook, Instagram)

4. **Assign Taxonomies**:
   - Select Role (Developer, Manager, Designer, etc.)
   - Select Department (Marketing, Engineering, Sales, etc.)

5. **Publish** the team member

### Frontend Display Options

#### Option 1: Shortcodes (Traditional)
```php
[team_showcase]                           // Basic display
[team_showcase columns="4"]               // 4-column layout
[team_showcase role="developer"]          // Filter by role
[team_showcase department="marketing"]    // Filter by department
[team_showcase show_bio="true"]          // Include biographies
```

#### Option 2: Gutenberg Blocks (Modern)
1. Add new block in editor
2. Search for "Team Showcase" or "Team Filters"
3. Configure options in block settings panel
4. Customize layout, filtering, and display options

#### Option 3: Template Integration
```php
<?php
// In your theme template
echo do_shortcode('[team_showcase columns="3" show_filter="true"]');
?>
```

## API Documentation

### Base URL
```
https://yoursite.com/wp-json/2creative/v1/
```

### Endpoints

#### Get All Team Members
```http
GET /wp-json/2creative/v1/team-members
```

**Response Example:**
```json
{
  "success": true,
  "data": [
    {
      "id": 123,
      "title": "John Smith",
      "job_title": "Senior Developer",
      "email": "john@company.com",
      "phone": "+1234567890",
      "bio": "Experienced full-stack developer...",
      "featured_image": "https://site.com/image.jpg",
      "roles": ["developer"],
      "departments": ["engineering"],
      "social_links": {
        "linkedin": "https://linkedin.com/in/johnsmith",
        "twitter": "https://twitter.com/johnsmith"
      }
    }
  ],
  "total": 1,
  "pages": 1
}
```

#### Get Single Team Member
```http
GET /wp-json/2creative/v1/team-members/{id}
```

### API Parameters
- `per_page`: Number of results (default: 10, max: 100)
- `page`: Page number for pagination
- `role`: Filter by role slug
- `department`: Filter by department slug
- `search`: Search in name and bio

### Testing API Endpoints

#### Using Browser
```
http://localhost/wordpress/wp-json/2creative/v1/team-members
```

#### Using cURL
```bash
curl -X GET "http://localhost/wordpress/wp-json/2creative/v1/team-members" \
     -H "Content-Type: application/json"
```

#### Using Postman
1. Create new GET request
2. URL: `http://localhost/wordpress/wp-json/2creative/v1/team-members`
3. Headers: `Content-Type: application/json`
4. Send request and verify JSON response

## Shortcode Reference

### Basic Shortcode
```php
[team_showcase]
```

### Complete Shortcode Options
```php
[team_showcase 
    columns="3"                    // Number of columns (1-6)
    limit="6"                      // Number of members to show (-1 for all)
    show_bio="true"               // Display biographies (true/false)
    bio_limit="100"               // Character limit for bio
    show_filter="true"            // Show filtering options (true/false)
    role="developer"              // Filter by specific role
    department="marketing"        // Filter by specific department
    orderby="menu_order"          // Sort order (menu_order, title, date)
    order="ASC"                   // Sort direction (ASC/DESC)
    layout="grid"                 // Layout type (grid/list)
    show_department_tabs="true"   // Enable department tabs
    show_search="false"           // Show search field
    show_role_filter="true"       // Show role dropdown
    show_department_filter="true" // Show department dropdown
    custom_class="my-team"        // Custom CSS class
]
```

### Filter-Only Shortcode
```php
[team_showcase_filters 
    show_department_tabs="true"
    show_search="false"
    show_role_filter="true"
    show_department_filter="true"
    ajax_container="#team-showcase-results"
]
```

## Gutenberg Blocks

### Team Showcase Block
**Block Name**: `team-showcase/team-grid`

**Features**:
- Visual block editor interface
- Real-time preview in editor
- Comprehensive settings panel
- Responsive layout options

**Settings Panel Options**:

#### Layout Settings
- **Columns**: 1-6 columns
- **Limit**: Number of members to display
- **Layout**: Grid or List view

#### Content Settings
- **Show Bio**: Toggle biography display
- **Bio Character Limit**: Control bio length
- **Show Filter**: Include filter controls

#### Filter Settings
- **Filter by Role**: Pre-filter by role
- **Filter by Department**: Pre-filter by department

#### Advanced Settings
- **Order By**: Sort criteria
- **Order**: Sort direction
- **Custom CSS Class**: Additional styling

### Team Filters Block
**Block Name**: `team-showcase/team-filters`

**Features**:
- Standalone filtering controls
- AJAX-powered interactions
- Department tabs support
- Search functionality

**Settings Panel Options**:
- **Show Search**: Enable search field
- **Show Role Filter**: Role dropdown
- **Show Department Filter**: Department dropdown
- **Use Department Tabs**: Tab-based navigation
- **AJAX Container**: Target element for results

## Department Tabs & Filtering

### Implementation Details

#### Department Tabs Features
- **Smooth Animations**: CSS transitions for professional appearance
- **Active State Indicators**: Clear visual feedback
- **Responsive Design**: Works on all device sizes
- **AJAX Loading**: No page refreshes required

#### Tab Structure
```html
<div class="department-tabs-container">
    <div class="department-tabs">
        <button class="department-tab active" data-department="">All</button>
        <button class="department-tab" data-department="marketing">Marketing</button>
        <button class="department-tab" data-department="engineering">Engineering</button>
        <button class="department-tab" data-department="sales">Sales</button>
    </div>
</div>
```

#### Enabling Department Tabs
```php
// Via Shortcode
[team_showcase show_department_tabs="true"]

// Via Gutenberg Block
// Enable "Use Department Tabs" in Team Filters block settings
```

### Filtering System

#### AJAX Implementation
- **No Page Reloads**: Seamless user experience
- **Loading States**: Visual feedback during requests
- **Error Handling**: Graceful failure management
- **Debug Logging**: Comprehensive troubleshooting

#### Filter Options
1. **Department Tabs**: Primary navigation method
2. **Role Dropdown**: Secondary filtering by job role
3. **Search Field**: Text-based member search
4. **Combined Filtering**: Multiple filters work together

## Testing Procedures

### Functional Testing

#### 1. Basic Display Testing
```php
// Test basic shortcode
[team_showcase]

// Verify:
- Team members display correctly
- Images load properly
- Bio text appears
- Social links work
```

#### 2. Filter Testing
```php
// Test department tabs
[team_showcase show_department_tabs="true"]

// Test procedure:
1. Click each department tab
2. Verify correct members show/hide
3. Check AJAX loading indicators
4. Test "All" tab functionality
```

#### 3. API Testing
```bash
# Test basic endpoint
curl http://localhost/wordpress/wp-json/2creative/v1/team-members

# Test with parameters
curl "http://localhost/wordpress/wp-json/2creative/v1/team-members?role=developer&per_page=5"

# Verify:
- JSON structure is correct
- All fields are present
- Pagination works
- Filtering works
```

#### 4. Block Testing
1. **Add Team Showcase Block**:
   - Search for "team" in block inserter
   - Verify block appears and loads
   - Test all settings in inspector panel
   - Preview functionality in editor

2. **Add Team Filters Block**:
   - Insert above Team Showcase block
   - Configure filter options
   - Test tab functionality
   - Verify AJAX integration

### Performance Testing

#### Load Testing
- Test with 50+ team members
- Verify pagination works correctly
- Check AJAX response times
- Monitor database queries

#### Compatibility Testing
- Test in different WordPress themes
- Verify mobile responsiveness
- Check cross-browser compatibility
- Test with other plugins active

## Technical Implementation

### AJAX Filtering System

#### Frontend JavaScript
```javascript
// Key components in team-showcase-filter.js
jQuery(document).ready(function($) {
    // Department tab click handler
    $('.department-tab').on('click', function() {
        var department = $(this).data('department');
        filterTeamMembers(department);
    });
    
    // AJAX request function
    function filterTeamMembers(department) {
        $.ajax({
            url: team_showcase_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'team_showcase_filter',
                department: department,
                nonce: team_showcase_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#team-showcase-results').html(response.data);
                }
            }
        });
    }
});
```

#### Backend PHP Handler
```php
// In class-filter.php
public function ajax_filter_team_members() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'team_showcase_nonce')) {
        wp_die('Security check failed');
    }
    
    // Get filter parameters
    $department = sanitize_text_field($_POST['department']);
    
    // Query team members
    $query_args = array(
        'post_type' => 'team_member',
        'posts_per_page' => -1
    );
    
    if (!empty($department)) {
        $query_args['tax_query'] = array(
            array(
                'taxonomy' => 'team_department',
                'field'    => 'slug',
                'terms'    => $department
            )
        );
    }
    
    $team_members = new WP_Query($query_args);
    
    // Generate HTML response
    ob_start();
    // ... render team members HTML
    $html = ob_get_clean();
    
    wp_send_json_success($html);
}
```

### REST API Implementation

#### Custom Endpoints Registration
```php
// In class-rest-api.php
public function register_routes() {
    register_rest_route('2creative/v1', '/team-members', array(
        'methods' => 'GET',
        'callback' => array($this, 'get_team_members'),
        'permission_callback' => '__return_true'
    ));
    
    register_rest_route('2creative/v1', '/team-members/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => array($this, 'get_team_member'),
        'permission_callback' => '__return_true'
    ));
}
```

#### Data Preparation
```php
private function prepare_team_member_for_response($post) {
    // Get meta fields
    $job_title = get_post_meta($post->ID, '_job_title', true);
    $email = get_post_meta($post->ID, '_email', true);
    $phone = get_post_meta($post->ID, '_phone', true);
    
    // Get taxonomies
    $roles = wp_get_post_terms($post->ID, 'team_role', array('fields' => 'slugs'));
    $departments = wp_get_post_terms($post->ID, 'team_department', array('fields' => 'slugs'));
    
    // Get social links
    $social_links = array(
        'linkedin' => get_post_meta($post->ID, '_linkedin', true),
        'twitter' => get_post_meta($post->ID, '_twitter', true),
        'facebook' => get_post_meta($post->ID, '_facebook', true),
        'instagram' => get_post_meta($post->ID, '_instagram', true)
    );
    
    return array(
        'id' => $post->ID,
        'title' => $post->post_title,
        'job_title' => $job_title,
        'email' => $email,
        'phone' => $phone,
        'bio' => $post->post_content,
        'featured_image' => get_the_post_thumbnail_url($post->ID, 'large'),
        'roles' => $roles,
        'departments' => $departments,
        'social_links' => array_filter($social_links)
    );
}
```

### Gutenberg Blocks Implementation

#### Block Registration (PHP)
```php
// In class-blocks.php
public function register_blocks() {
    wp_register_script(
        'team-showcase-blocks',
        TEAM_SHOWCASE_PLUGIN_URL . 'assets/js/blocks.js',
        array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
        TEAM_SHOWCASE_VERSION
    );
    
    register_block_type('team-showcase/team-grid', array(
        'editor_script' => 'team-showcase-blocks',
        'render_callback' => array($this, 'render_team_showcase_block'),
        'attributes' => array(
            'columns' => array('type' => 'number', 'default' => 3),
            'limit' => array('type' => 'number', 'default' => -1),
            'showBio' => array('type' => 'boolean', 'default' => true)
            // ... more attributes
        )
    ));
}
```

#### Block JavaScript (React Components)
```javascript
// In blocks.js
registerBlockType('team-showcase/team-grid', {
    title: __('Team Showcase', 'team-showcase'),
    description: __('Display your team members in a responsive grid layout.', 'team-showcase'),
    category: 'widgets',
    icon: 'groups',
    
    edit: function(props) {
        const { attributes, setAttributes } = props;
        
        return (
            wp.element.createElement(Fragment, null,
                // Inspector Controls
                wp.element.createElement(InspectorControls, null,
                    // ... settings panels
                ),
                
                // Block Preview
                wp.element.createElement('div', blockProps,
                    // ... preview content
                )
            )
        );
    },
    
    save: function() {
        return null; // Server-side rendering
    }
});
```

## Troubleshooting

### Common Issues

#### 1. Blocks Not Appearing in Editor
**Problem**: Gutenberg blocks don't show in search results

**Solution**:
- Check browser console for JavaScript errors
- Verify blocks.js file syntax
- Ensure wp-scripts dependencies are loaded
- Clear browser cache and reload editor

#### 2. AJAX Filtering Not Working
**Problem**: Department tabs don't filter content

**Solution**:
- Verify AJAX URL is correctly localized
- Check nonce verification
- Enable WordPress debug logging
- Inspect network requests in browser dev tools

#### 3. API Endpoints Returning 404
**Problem**: REST API calls fail with 404 error

**Solution**:
- Flush permalinks (Settings → Permalinks → Save)
- Verify routes are registered correctly
- Check .htaccess file permissions
- Test with default permalinks

#### 4. Styling Issues
**Problem**: Team members display incorrectly

**Solution**:
- Check CSS file loading
- Verify theme compatibility
- Inspect element styles in browser
- Add custom CSS if needed

### Debug Mode

#### Enable WordPress Debug Logging
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

#### Plugin Debug Features
- Console logging in JavaScript files
- PHP error logging in filter functions
- API request/response logging
- Block registration debugging

### Performance Optimization

#### Caching Considerations
- Use object caching for team member queries
- Implement transients for expensive operations
- Optimize image sizes and formats
- Minify CSS and JavaScript files

#### Database Optimization
- Index custom meta fields if needed
- Optimize taxonomy queries
- Use efficient WP_Query parameters
- Implement pagination for large datasets

## Conclusion

The Team Showcase Plugin provides a comprehensive solution for displaying team members with modern WordPress features including:

- **Flexible Display Options**: Shortcodes, Gutenberg blocks, and template integration
- **Advanced Filtering**: Department tabs, role filters, and search functionality
- **API Integration**: RESTful endpoints for external integrations
- **Modern UI**: Responsive design with smooth animations
- **Developer Friendly**: Well-documented code following WordPress standards

This implementation demonstrates modern WordPress development practices including custom post types, REST API development, Gutenberg block creation, and AJAX functionality.

### Assignment Completion Summary

**Tasks Completed**:
1. ✅ Implemented department tabs to replace dropdown filters
2. ✅ Created custom REST API endpoints with 2creative/v1 namespace
3. ✅ Developed Gutenberg blocks for modern WordPress editing
4. ✅ Enhanced AJAX filtering system with error handling
5. ✅ Added comprehensive debugging and testing capabilities
6. ✅ Created detailed documentation and usage guides

**Learning Outcomes**:
- WordPress plugin development best practices
- Custom post type and taxonomy implementation
- REST API development and testing
- Gutenberg block development with React
- AJAX programming and user experience enhancement
- Modern WordPress development workflows

### Future Enhancements

Potential improvements for future development:
- Advanced search with autocomplete
- Team member import/export functionality
- Integration with popular page builders
- Multi-site network support
- Advanced permission controls
- Performance analytics and reporting