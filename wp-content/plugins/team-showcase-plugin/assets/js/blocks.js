/**
 * Team Showcase Gutenberg Blocks
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

(function() {
    'use strict';

    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { 
        InspectorControls, 
        useBlockProps 
    } = wp.blockEditor;
    const { 
        PanelBody, 
        RangeControl, 
        ToggleControl, 
        SelectControl,
        TextControl
    } = wp.components;
    const { Fragment } = wp.element;

    // Ensure teamShowcaseBlocks is available
    const blockData = window.teamShowcaseBlocks || { roles: [], departments: [] };

    // Register Team Showcase Block
    registerBlockType('team-showcase/team-grid', {
        title: __('Team Showcase', 'team-showcase'),
        description: __('Display your team members in a responsive grid layout.', 'team-showcase'),
        category: 'widgets',
        icon: 'groups',
        keywords: [
            __('team', 'team-showcase'), 
            __('members', 'team-showcase'), 
            __('staff', 'team-showcase'), 
            __('people', 'team-showcase'),
            __('showcase', 'team-showcase')
        ],
        supports: {
            html: false,
            align: ['wide', 'full']
        },
        attributes: {
            columns: {
                type: 'number',
                default: 3
            },
            limit: {
                type: 'number',
                default: -1
            },
            showBio: {
                type: 'boolean',
                default: true
            },
            bioLimit: {
                type: 'number',
                default: 100
            },
            showFilter: {
                type: 'boolean',
                default: false
            },
            role: {
                type: 'string',
                default: ''
            },
            department: {
                type: 'string',
                default: ''
            },
            orderBy: {
                type: 'string',
                default: 'menu_order'
            },
            order: {
                type: 'string',
                default: 'ASC'
            },
            layout: {
                type: 'string',
                default: 'grid'
            },
            customClass: {
                type: 'string',
                default: ''
            }
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const {
                columns,
                limit,
                showBio,
                bioLimit,
                showFilter,
                role,
                department,
                orderBy,
                order,
                layout,
                customClass
            } = attributes;

            const blockProps = useBlockProps({
                className: 'team-showcase-block-editor'
            });

            return (
                wp.element.createElement(Fragment, null,
                    wp.element.createElement(InspectorControls, null,
                        wp.element.createElement(PanelBody, {
                            title: __('Layout Settings', 'team-showcase'),
                            initialOpen: true
                        },
                            wp.element.createElement(RangeControl, {
                                label: __('Columns', 'team-showcase'),
                                value: columns,
                                onChange: (value) => setAttributes({ columns: value }),
                                min: 1,
                                max: 6
                            }),
                            wp.element.createElement(RangeControl, {
                                label: __('Limit (members to show)', 'team-showcase'),
                                value: limit === -1 ? 0 : limit,
                                onChange: (value) => setAttributes({ limit: value === 0 ? -1 : value }),
                                min: 0,
                                max: 50,
                                help: __('Set to 0 for no limit', 'team-showcase')
                            }),
                            wp.element.createElement(SelectControl, {
                                label: __('Layout', 'team-showcase'),
                                value: layout,
                                options: [
                                    { label: __('Grid', 'team-showcase'), value: 'grid' },
                                    { label: __('List', 'team-showcase'), value: 'list' }
                                ],
                                onChange: (value) => setAttributes({ layout: value })
                            })
                        ),

                        wp.element.createElement(PanelBody, {
                            title: __('Content Settings', 'team-showcase'),
                            initialOpen: false
                        },
                            wp.element.createElement(ToggleControl, {
                                label: __('Show Bio', 'team-showcase'),
                                checked: showBio,
                                onChange: (value) => setAttributes({ showBio: value })
                            }),
                            showBio && wp.element.createElement(RangeControl, {
                                label: __('Bio Character Limit', 'team-showcase'),
                                value: bioLimit,
                                onChange: (value) => setAttributes({ bioLimit: value }),
                                min: 50,
                                max: 500
                            }),
                            wp.element.createElement(ToggleControl, {
                                label: __('Show Filter', 'team-showcase'),
                                checked: showFilter,
                                onChange: (value) => setAttributes({ showFilter: value }),
                                help: __('Add filter controls above the team grid', 'team-showcase')
                            })
                        ),

                        wp.element.createElement(PanelBody, {
                            title: __('Filter Settings', 'team-showcase'),
                            initialOpen: false
                        },
                            wp.element.createElement(SelectControl, {
                                label: __('Filter by Role', 'team-showcase'),
                                value: role,
                                options: blockData.roles,
                                onChange: (value) => setAttributes({ role: value })
                            }),
                            wp.element.createElement(SelectControl, {
                                label: __('Filter by Department', 'team-showcase'),
                                value: department,
                                options: blockData.departments,
                                onChange: (value) => setAttributes({ department: value })
                            })
                        ),

                        wp.element.createElement(PanelBody, {
                            title: __('Advanced Settings', 'team-showcase'),
                            initialOpen: false
                        },
                            wp.element.createElement(SelectControl, {
                                label: __('Order By', 'team-showcase'),
                                value: orderBy,
                                options: [
                                    { label: __('Menu Order', 'team-showcase'), value: 'menu_order' },
                                    { label: __('Name', 'team-showcase'), value: 'title' },
                                    { label: __('Date Created', 'team-showcase'), value: 'date' },
                                    { label: __('Date Modified', 'team-showcase'), value: 'modified' }
                                ],
                                onChange: (value) => setAttributes({ orderBy: value })
                            }),
                            wp.element.createElement(SelectControl, {
                                label: __('Order', 'team-showcase'),
                                value: order,
                                options: [
                                    { label: __('Ascending', 'team-showcase'), value: 'ASC' },
                                    { label: __('Descending', 'team-showcase'), value: 'DESC' }
                                ],
                                onChange: (value) => setAttributes({ order: value })
                            }),
                            wp.element.createElement(TextControl, {
                                label: __('Custom CSS Class', 'team-showcase'),
                                value: customClass,
                                onChange: (value) => setAttributes({ customClass: value })
                            })
                        )
                    ),

                    wp.element.createElement('div', blockProps,
                        wp.element.createElement('div', { className: 'team-showcase-block-preview' },
                            wp.element.createElement('div', { className: 'block-icon' },
                                wp.element.createElement('span', { className: 'dashicons dashicons-groups' })
                            ),
                            wp.element.createElement('h3', null, __('Team Showcase', 'team-showcase')),
                            wp.element.createElement('div', { className: 'block-settings' },
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Columns:', 'team-showcase') + ' '),
                                    columns
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Layout:', 'team-showcase') + ' '),
                                    layout
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Show Bio:', 'team-showcase') + ' '),
                                    showBio ? __('Yes', 'team-showcase') : __('No', 'team-showcase')
                                ),
                                showBio && wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Bio Limit:', 'team-showcase') + ' '),
                                    bioLimit + ' ' + __('characters', 'team-showcase')
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Show Filter:', 'team-showcase') + ' '),
                                    showFilter ? __('Yes', 'team-showcase') : __('No', 'team-showcase')
                                ),
                                role && wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Role Filter:', 'team-showcase') + ' '),
                                    role
                                ),
                                department && wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Department Filter:', 'team-showcase') + ' '),
                                    department
                                )
                            ),
                            wp.element.createElement('p', { className: 'block-description' },
                                __('This block will display your team members. Configure the settings in the sidebar to customize the layout and filtering options.', 'team-showcase')
                            )
                        )
                    )
                )
            );
        },

        save: function() {
            // Return null since we're rendering via PHP
            return null;
        }
    });

    // Register Team Filter Block
    registerBlockType('team-showcase/team-filters', {
        title: __('Team Filters', 'team-showcase'),
        description: __('Add filtering controls for team showcase.', 'team-showcase'),
        category: 'widgets',
        icon: 'filter',
        keywords: [
            __('team', 'team-showcase'), 
            __('filter', 'team-showcase'), 
            __('search', 'team-showcase'),
            __('filters', 'team-showcase')
        ],
        supports: {
            html: false
        },
        attributes: {
            showSearch: {
                type: 'boolean',
                default: false
            },
            showRoleFilter: {
                type: 'boolean',
                default: true
            },
            showDepartmentFilter: {
                type: 'boolean',
                default: true
            },
            showDepartmentTabs: {
                type: 'boolean',
                default: false
            },
            ajaxContainer: {
                type: 'string',
                default: '#team-showcase-results'
            }
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const {
                showSearch,
                showRoleFilter,
                showDepartmentFilter,
                showDepartmentTabs,
                ajaxContainer
            } = attributes;

            const blockProps = useBlockProps({
                className: 'team-filter-block-editor'
            });

            return (
                wp.element.createElement(Fragment, null,
                    wp.element.createElement(InspectorControls, null,
                        wp.element.createElement(PanelBody, {
                            title: __('Filter Options', 'team-showcase'),
                            initialOpen: true
                        },
                            wp.element.createElement(ToggleControl, {
                                label: __('Show Search', 'team-showcase'),
                                checked: showSearch,
                                onChange: (value) => setAttributes({ showSearch: value })
                            }),
                            wp.element.createElement(ToggleControl, {
                                label: __('Show Role Filter', 'team-showcase'),
                                checked: showRoleFilter,
                                onChange: (value) => setAttributes({ showRoleFilter: value })
                            }),
                            wp.element.createElement(ToggleControl, {
                                label: __('Show Department Filter', 'team-showcase'),
                                checked: showDepartmentFilter,
                                onChange: (value) => setAttributes({ showDepartmentFilter: value })
                            }),
                            wp.element.createElement(ToggleControl, {
                                label: __('Use Department Tabs', 'team-showcase'),
                                checked: showDepartmentTabs,
                                onChange: (value) => setAttributes({ showDepartmentTabs: value }),
                                help: __('Show departments as tabs instead of dropdown', 'team-showcase')
                            })
                        ),

                        wp.element.createElement(PanelBody, {
                            title: __('Advanced Settings', 'team-showcase'),
                            initialOpen: false
                        },
                            wp.element.createElement(TextControl, {
                                label: __('AJAX Container', 'team-showcase'),
                                value: ajaxContainer,
                                onChange: (value) => setAttributes({ ajaxContainer: value }),
                                help: __('CSS selector for the results container', 'team-showcase')
                            })
                        )
                    ),

                    wp.element.createElement('div', blockProps,
                        wp.element.createElement('div', { className: 'team-filter-block-preview' },
                            wp.element.createElement('div', { className: 'block-icon' },
                                wp.element.createElement('span', { className: 'dashicons dashicons-filter' })
                            ),
                            wp.element.createElement('h3', null, __('Team Filters', 'team-showcase')),
                            wp.element.createElement('div', { className: 'block-settings' },
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Search:', 'team-showcase') + ' '),
                                    showSearch ? __('Enabled', 'team-showcase') : __('Disabled', 'team-showcase')
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Role Filter:', 'team-showcase') + ' '),
                                    showRoleFilter ? __('Enabled', 'team-showcase') : __('Disabled', 'team-showcase')
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Department Filter:', 'team-showcase') + ' '),
                                    showDepartmentFilter ? __('Enabled', 'team-showcase') : __('Disabled', 'team-showcase')
                                ),
                                wp.element.createElement('p', null,
                                    wp.element.createElement('strong', null, __('Department Tabs:', 'team-showcase') + ' '),
                                    showDepartmentTabs ? __('Enabled', 'team-showcase') : __('Disabled', 'team-showcase')
                                )
                            ),
                            wp.element.createElement('p', { className: 'block-description' },
                                __('This block will display filtering controls for team members. Place it above a Team Showcase block for best results.', 'team-showcase')
                            )
                        )
                    )
                )
            );
        },

        save: function() {
            // Return null since we're rendering via PHP
            return null;
        }
    });

})();