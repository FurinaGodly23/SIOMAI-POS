# Use an official PHP image as a base
FROM php:8.2-apache

# Set the working directory in the container
WORKDIR /var/www/html

# Copy your application files into the container
COPY . /var/www/html

# Enable Apache rewrite module (needed for .htaccess)
RUN a2enmod rewrite

# Expose port 80 (default for Apache)
EXPOSE 80

# The default command to run when the container starts (Apache will start automatically)
CMD ["apache2-foreground"] 