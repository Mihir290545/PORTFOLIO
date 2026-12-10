import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { validateContactFields } from '../src/services/contactService.js';
import { PROFILE } from '../src/data/portfolioData.js';
import { FEATURED_PROJECTS, OTHER_REPOSITORIES } from '../src/data/projectsData.js';

const rootDir = process.cwd();

test('validateContactFields accepts valid contact input', () => {
  const errors = validateContactFields({
    name: 'Rohan Mehta',
    email: 'rohan@company.com',
    subject: 'Junior Full Stack Developer Interview',
    message: 'Hi Mihir, we reviewed your TaskSphere and DevDock repositories and would love to chat.',
  });
  assert.deepEqual(errors, {});
});

test('validateContactFields rejects empty required fields', () => {
  const errors = validateContactFields({
    name: '',
    email: '',
    subject: '',
    message: '',
  });
  assert.ok(errors.name);
  assert.ok(errors.email);
  assert.ok(errors.subject);
  assert.ok(errors.message);
});

test('validateContactFields rejects malformed emails', () => {
  const badEmails = ['plainaddress', 'user@', '@example.com', 'user@localhost', 'a b@example.com'];
  for (const email of badEmails) {
    const errors = validateContactFields({
      name: 'Tester',
      email,
      subject: 'Valid subject',
      message: 'Valid message body exceeding ten characters.',
    });
    assert.ok(errors.email, `Expected "${email}" to fail email validation`);
  }
});

test('validateContactFields enforces minimum and maximum lengths', () => {
  const errors = validateContactFields({
    name: 'M',
    email: 'valid@example.com',
    subject: 'Hi',
    message: 'Too short',
  });
  assert.ok(errors.name);
  assert.ok(errors.subject);
  assert.ok(errors.message);
});

test('all referenced public assets exist on disk', () => {
  const assets = [
    PROFILE.photoUrl,
    PROFILE.resumeUrl,
    ...FEATURED_PROJECTS.map((project) => project.image),
  ];

  for (const assetUrl of assets) {
    const cleanRel = assetUrl.replace(/^\//, '');
    const fullPath = path.join(rootDir, 'public', cleanRel);
    assert.ok(fs.existsSync(fullPath), `Missing public asset: ${fullPath}`);
  }
});

test('all GitHub and verified live links are well-formed', () => {
  for (const project of FEATURED_PROJECTS) {
    assert.match(project.githubUrl, /^https:\/\/github\.com\/Mihir290545\//);
    if (project.liveUrl) {
      assert.match(project.liveUrl, /^https:\/\//);
    }
  }
  for (const repo of OTHER_REPOSITORIES) {
    assert.match(repo.githubUrl, /^https:\/\/github\.com\/Mihir290545\//);
  }
});
