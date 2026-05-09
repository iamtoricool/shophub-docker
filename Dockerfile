FROM php:8.2-apache

# Install ModSecurity, Apache utilities, and required dependencies
RUN apt-get update && apt-get install -y \
    libapache2-mod-security2 \
    modsecurity-crs \
    curl \
    && a2enmod security2 \
    && rm -rf /var/lib/apt/lists/*

# Configure ModSecurity in blocking mode
RUN echo "SecRuleEngine On" >> /etc/modsecurity/modsecurity.conf && \
    echo "SecAuditEngine RelevantOnly" >> /etc/modsecurity/modsecurity.conf && \
    echo "SecAuditLogRelevantStatus ^(?:5|4(?!04))" >> /etc/modsecurity/modsecurity.conf && \
    echo "SecAuditLogParts ABIJDEFHZ" >> /etc/modsecurity/modsecurity.conf && \
    echo "SecAuditLogType Serial" >> /etc/modsecurity/modsecurity.conf && \
    echo "SecAuditLog /var/log/apache2/modsec_audit.log" >> /etc/modsecurity/modsecurity.conf

# Copy custom rules
COPY rules/sql-injection.rules /etc/modsecurity/rules/sql-injection.rules
COPY rules/bot-detection.rules /etc/modsecurity/rules/bot-detection.rules

# Create a placeholder to ensure the wildcard include works
RUN mkdir -p /etc/modsecurity/rules && \
    echo "# ShopHub Custom WAF Rules" > /etc/modsecurity/rules/README.conf

# Include custom rules only (skip system CRS to avoid conflicts)
RUN echo "Include /etc/modsecurity/rules/*.conf" >> /etc/apache2/mods-enabled/security2.conf

# Copy vulnerable PHP test page
COPY index.php /var/www/html/index.php

# Create log directory
RUN mkdir -p /var/log/apache2 && touch /var/log/apache2/modsec_audit.log

# Expose port 8080 (mapped to Apache port 80)
EXPOSE 80

# Set working directory
WORKDIR /var/www/html

# Start Apache
CMD ["apache2-foreground"]