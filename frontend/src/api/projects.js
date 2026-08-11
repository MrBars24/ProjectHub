import httpRequest from '../router/request';

export const getProjects = async (payload = {}) => {
  const { data } = await httpRequest.get('/api/projects', payload);

  return data;
};

export const createProject = async (payload) => {
    const { data } = await httpRequest.post('/api/projects', payload);

    return data;
};

export const updateProject = async (id, payload) => {
    const { data } = await httpRequest.put('/api/projects/' + id, payload);

    return data;
};

export const deleteProject = async (id) => {
    const { data } = await httpRequest.delete('/api/projects/' + id);

    return data;
};