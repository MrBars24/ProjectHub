FROM node:20-alpine

WORKDIR /app

# Copy package files first to leverage Docker layer caching
COPY package*.json ./

# Install dependencies inside the container
RUN npm install

# Copy the rest of the frontend source code
COPY . .

EXPOSE 5173

# Run Vite with host exposure so it's accessible outside the container
CMD ["npm", "run", "dev", "--", "--host"]