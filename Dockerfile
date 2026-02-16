FROM php:8.2-fpm-alpine

# Copy website files
COPY . /var/www/html

# Install nginx and supervisor  
RUN apk add --no-cache nginx supervisor

# Copy config files
COPY supervisord.conf /etc/supervisord.conf

# Remove default nginx config and use our own
RUN rm -f /etc/nginx/http.conf /etc/nginx/conf.d/default.conf && \
    apk add --no-cache curl

# Create nginx config
COPY nginx.conf /etc/nginx/http.d/default.conf

EXPOSE 80
CMD ["supervisord", "-c", "/etc/supervisord.conf"]