/*This is a plugin called grunt contain a website reload script (by browsersync) to reload 
website when you edit and save your work*/
// type grunt in the terminal to get access to the local url 

module.exports = function (grunt) {
    grunt.initConfig({
        browserSync: {
            dev: {
                bsFiles: {
                    src: [
                        'theme/style.css',        // Watch CSS
                        '**/*.php',               // Watch PHP
                        'theme/js/script.min.js',  // Watch JavaScript
                        "images/**/*.{png,jpg,gif,svg}" //Watch PNG, JPG,GIF,SVG
                    ]
                },
                options: {
                    proxy: "http://templates.local/", // Your Local by Flywheel URL
                    host: "0.0.0.0",
                    port: 4000,
                    notify: false,
                }
            }
        }
    });

    // Load tasks
    grunt.loadNpmTasks('grunt-browser-sync');
    

    // Register default task
    grunt.registerTask('default', ['browserSync']);
};                                                                                                                                                                                                                                                                                                                                  